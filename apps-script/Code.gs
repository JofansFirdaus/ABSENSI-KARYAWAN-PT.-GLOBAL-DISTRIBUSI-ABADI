const TZ = 'Asia/Jakarta';
const CACHE_SECONDS = 21600;
const ANNUAL_LEAVE_DAYS = 12;

const SHEETS = {
  EMPLOYEES: 'Employees',
  ATTENDANCE: 'Attendance',
  LEAVE: 'LeaveRequests',
  PAYROLL: 'Payroll'
};

const HEADERS = {
  Employees: ['EmployeeID', 'Name', 'PasswordHash', 'Role', 'Active'],
  Attendance: ['Timestamp', 'EmployeeID', 'Name', 'Type', 'Date', 'Time', 'Latitude', 'Longitude', 'PhotoURL'],
  LeaveRequests: ['RequestID', 'Timestamp', 'EmployeeID', 'Name', 'Type', 'StartDate', 'EndDate', 'Reason', 'Status'],
  Payroll: ['PayrollID', 'EmployeeID', 'Period', 'BaseSalary', 'Allowance', 'Deduction', 'NetSalary', 'Status']
};

function doGet() {
  ensureDatabase();
  return HtmlService.createTemplateFromFile('Index')
    .evaluate()
    .setTitle('Absensi GDA')
    .setXFrameOptionsMode(HtmlService.XFrameOptionsMode.ALLOWALL)
    .addMetaTag('viewport', 'width=device-width, initial-scale=1');
}

function setupDatabase() {
  ensureDatabase();
  const spreadsheet = getSpreadsheet();
  return {
    ok: true,
    spreadsheetId: spreadsheet.getId(),
    spreadsheetUrl: spreadsheet.getUrl()
  };
}

function loginEmployee(employeeId, password) {
  const employee = findEmployee(employeeId);
  if (!employee || String(employee.Active).toUpperCase() !== 'TRUE' || employee.PasswordHash !== hashPassword(password)) {
    throw new Error('NIP dan password tidak sesuai.');
  }

  const token = Utilities.getUuid();
  CacheService.getScriptCache().put(token, JSON.stringify({
    employeeId: employee.EmployeeID,
    role: employee.Role
  }), CACHE_SECONDS);

  return {
    ok: true,
    token: token,
    employee: {
      employeeId: employee.EmployeeID,
      name: employee.Name,
      role: employee.Role
    }
  };
}

function getDashboard(token) {
  const session = requireSession(token);
  const employee = findEmployee(session.employeeId);
  const attendance = getRows(SHEETS.ATTENDANCE)
    .filter(row => row.EmployeeID === session.employeeId)
    .sort((a, b) => new Date(b.Timestamp) - new Date(a.Timestamp));
  const today = todayString();
  const todayRows = attendance.filter(row => row.Date === today);
  const leaveRequests = getRows(SHEETS.LEAVE)
    .filter(row => row.EmployeeID === session.employeeId);
  const currentYear = Utilities.formatDate(new Date(), TZ, 'yyyy');
  const approvedLeave = leaveRequests.filter(row =>
    row.Status === 'approved' && String(row.StartDate).startsWith(currentYear)
  );
  const usedLeaveDays = approvedLeave.reduce((total, row) => {
    return total + countWorkingDays(row.StartDate, row.EndDate);
  }, 0);

  return {
    ok: true,
    employee: {
      employeeId: employee.EmployeeID,
      name: employee.Name,
      role: employee.Role
    },
    attendance: {
      checkedIn: todayRows.some(row => row.Type === 'IN'),
      checkedOut: todayRows.some(row => row.Type === 'OUT'),
      recent: attendance.slice(0, 10).map(formatAttendance)
    },
    leave: {
      remainingDays: Math.max(0, ANNUAL_LEAVE_DAYS - usedLeaveDays),
      pendingCount: leaveRequests.filter(row => row.Status === 'pending').length,
      requests: leaveRequests.sort((a, b) => new Date(b.Timestamp) - new Date(a.Timestamp)).map(formatLeaveRequest)
    }
  };
}

function clockIn(token, payload) {
  const session = requireSession(token);
  const today = todayString();
  const rows = getRows(SHEETS.ATTENDANCE);
  if (rows.some(row => row.EmployeeID === session.employeeId && row.Date === today && row.Type === 'IN')) {
    throw new Error('Anda sudah absen masuk hari ini.');
  }

  const coordinates = validateCoordinates(payload);
  const photoUrl = savePhoto(payload.photo, 'IN');
  appendAttendance(session.employeeId, 'IN', coordinates.latitude, coordinates.longitude, photoUrl);
  return { ok: true, message: 'Absen masuk berhasil dicatat.' };
}

function clockOut(token, payload) {
  const session = requireSession(token);
  const today = todayString();
  const rows = getRows(SHEETS.ATTENDANCE);
  const todayRows = rows.filter(row => row.EmployeeID === session.employeeId && row.Date === today);

  if (!todayRows.some(row => row.Type === 'IN')) {
    throw new Error('Anda belum absen masuk hari ini.');
  }
  if (todayRows.some(row => row.Type === 'OUT')) {
    throw new Error('Anda sudah absen pulang hari ini.');
  }

  const coordinates = validateCoordinates(payload);
  const photoUrl = savePhoto(payload.photo, 'OUT');
  appendAttendance(session.employeeId, 'OUT', coordinates.latitude, coordinates.longitude, photoUrl);
  return { ok: true, message: 'Absen pulang berhasil dicatat.' };
}

function submitLeave(token, payload) {
  const session = requireSession(token);
  const employee = findEmployee(session.employeeId);
  const type = String(payload.type || '');
  const startDate = String(payload.startDate || '');
  const endDate = String(payload.endDate || '');
  const reason = String(payload.reason || '').trim();

  if (!['cuti', 'izin'].includes(type)) {
    throw new Error('Jenis pengajuan tidak valid.');
  }
  if (!isValidDate(startDate) || !isValidDate(endDate) || endDate < startDate) {
    throw new Error('Rentang tanggal pengajuan tidak valid.');
  }
  if (startDate < todayString()) {
    throw new Error('Tanggal mulai tidak boleh kurang dari hari ini.');
  }
  if (!reason || reason.length > 1000) {
    throw new Error('Alasan pengajuan wajib diisi maksimal 1000 karakter.');
  }

  const requestId = 'REQ-' + Utilities.getUuid().slice(0, 8).toUpperCase();
  getSpreadsheet().getSheetByName(SHEETS.LEAVE).appendRow([
    requestId,
    new Date(),
    session.employeeId,
    employee.Name,
    type,
    startDate,
    endDate,
    reason,
    'pending'
  ]);

  return { ok: true, message: 'Pengajuan berhasil dikirim.' };
}

function getLeaveRequests(token) {
  const session = requireSession(token);
  return {
    ok: true,
    requests: getRows(SHEETS.LEAVE)
      .filter(row => row.EmployeeID === session.employeeId)
      .sort((a, b) => new Date(b.Timestamp) - new Date(a.Timestamp))
      .map(formatLeaveRequest)
  };
}

function getPayroll(token) {
  const session = requireSession(token);
  return {
    ok: true,
    payroll: getRows(SHEETS.PAYROLL)
      .filter(row => row.EmployeeID === session.employeeId)
      .sort((a, b) => String(b.Period).localeCompare(String(a.Period)))
      .map(row => ({
        period: row.Period,
        baseSalary: Number(row.BaseSalary),
        allowance: Number(row.Allowance),
        deduction: Number(row.Deduction),
        netSalary: Number(row.NetSalary),
        status: row.Status
      }))
  };
}

function adminGetRequests(token) {
  const session = requireAdmin(token);
  return {
    ok: true,
    requests: getRows(SHEETS.LEAVE)
      .sort((a, b) => new Date(b.Timestamp) - new Date(a.Timestamp))
      .map(formatLeaveRequest)
  };
}

function adminApproveRequest(token, requestId) {
  return updateLeaveStatus(token, requestId, 'approved');
}

function adminRejectRequest(token, requestId) {
  return updateLeaveStatus(token, requestId, 'rejected');
}

function updateLeaveStatus(token, requestId, status) {
  requireAdmin(token);
  const sheet = getSpreadsheet().getSheetByName(SHEETS.LEAVE);
  const rows = getRows(SHEETS.LEAVE);
  const target = rows.find(row => row.RequestID === requestId);

  if (!target) {
    throw new Error('Pengajuan tidak ditemukan.');
  }
  if (target.Status !== 'pending') {
    throw new Error('Pengajuan ini sudah diproses.');
  }

  const rowIndex = rows.indexOf(target) + 2;
  sheet.getRange(rowIndex, 9).setValue(status);
  return {
    ok: true,
    message: status === 'approved' ? 'Pengajuan berhasil disetujui.' : 'Pengajuan berhasil ditolak.'
  };
}

function ensureDatabase() {
  const spreadsheet = getSpreadsheet();
  Object.keys(HEADERS).forEach(sheetName => {
    const sheet = spreadsheet.getSheetByName(sheetName) || spreadsheet.insertSheet(sheetName);
    if (sheet.getLastRow() === 0) {
      sheet.appendRow(HEADERS[sheetName]);
    } else {
      const existingHeaders = sheet.getRange(1, 1, 1, sheet.getLastColumn()).getValues()[0];
      HEADERS[sheetName].forEach((header, index) => {
        if (existingHeaders[index] !== header) {
          sheet.getRange(1, index + 1).setValue(header);
        }
      });
    }
    sheet.setFrozenRows(1);
  });

  seedEmployees();
  seedPayroll();
}

function getSpreadsheet() {
  const properties = PropertiesService.getScriptProperties();
  const existingId = properties.getProperty('SPREADSHEET_ID');
  if (existingId) {
    return SpreadsheetApp.openById(existingId);
  }

  const spreadsheet = SpreadsheetApp.create('Absensi GDA');
  properties.setProperty('SPREADSHEET_ID', spreadsheet.getId());
  return spreadsheet;
}

function seedEmployees() {
  const sheet = getSpreadsheet().getSheetByName(SHEETS.EMPLOYEES);
  const employees = getRows(SHEETS.EMPLOYEES);
  const defaults = [
    ['ADMIN', 'Administrator', hashPassword('admin123'), 'admin', 'TRUE'],
    ['EMP001', 'Jofan Firdaus', hashPassword('123456'), 'employee', 'TRUE']
  ];

  defaults.forEach(employee => {
    if (!employees.some(row => row.EmployeeID === employee[0])) {
      sheet.appendRow(employee);
    }
  });
}

function seedPayroll() {
  const sheet = getSpreadsheet().getSheetByName(SHEETS.PAYROLL);
  const rows = getRows(SHEETS.PAYROLL);
  const period = Utilities.formatDate(new Date(), TZ, 'yyyy-MM');

  if (!rows.some(row => row.EmployeeID === 'EMP001' && row.Period === period)) {
    sheet.appendRow(['PAY-' + period + '-EMP001', 'EMP001', period, 5000000, 500000, 125000, 5375000, 'Diproses']);
  }
}

function findEmployee(employeeId) {
  return getRows(SHEETS.EMPLOYEES).find(row => row.EmployeeID === String(employeeId));
}

function requireSession(token) {
  const rawSession = CacheService.getScriptCache().get(String(token || ''));
  if (!rawSession) {
    throw new Error('Sesi berakhir. Silakan login kembali.');
  }
  return JSON.parse(rawSession);
}

function requireAdmin(token) {
  const session = requireSession(token);
  if (session.role !== 'admin') {
    throw new Error('Akses admin diperlukan.');
  }
  return session;
}

function appendAttendance(employeeId, type, latitude, longitude, photoUrl) {
  const employee = findEmployee(employeeId);
  const now = new Date();
  getSpreadsheet().getSheetByName(SHEETS.ATTENDANCE).appendRow([
    now,
    employeeId,
    employee.Name,
    type,
    Utilities.formatDate(now, TZ, 'yyyy-MM-dd'),
    Utilities.formatDate(now, TZ, 'HH:mm'),
    String(latitude),
    String(longitude),
    photoUrl
  ]);
}

function savePhoto(dataUrl, type) {
  const match = String(dataUrl || '').match(/^data:image\/jpeg;base64,(.+)$/);
  if (!match) {
    throw new Error('Foto selfie tidak valid.');
  }
  if (match[1].length > 7000000) {
    throw new Error('Ukuran foto selfie terlalu besar.');
  }

  const folder = getPhotoFolder();
  const blob = Utilities.newBlob(Utilities.base64Decode(match[1]), 'image/jpeg', type + '-' + Utilities.getUuid() + '.jpg');
  const file = folder.createFile(blob);
  file.setSharing(DriveApp.Access.ANYONE_WITH_LINK, DriveApp.Permission.VIEW);
  return 'https://drive.google.com/uc?export=view&id=' + file.getId();
}

function validateCoordinates(payload) {
  const latitude = Number(payload.latitude);
  const longitude = Number(payload.longitude);
  if (!Number.isFinite(latitude) || latitude < -90 || latitude > 90 ||
      !Number.isFinite(longitude) || longitude < -180 || longitude > 180) {
    throw new Error('Koordinat GPS tidak valid.');
  }
  return { latitude: latitude, longitude: longitude };
}

function getPhotoFolder() {
  const properties = PropertiesService.getScriptProperties();
  const existingId = properties.getProperty('PHOTO_FOLDER_ID');
  if (existingId) {
    return DriveApp.getFolderById(existingId);
  }

  const folder = DriveApp.createFolder('Absensi GDA Photos');
  properties.setProperty('PHOTO_FOLDER_ID', folder.getId());
  return folder;
}

function getRows(sheetName) {
  const sheet = getSpreadsheet().getSheetByName(sheetName);
  const lastRow = sheet.getLastRow();
  if (lastRow < 2) {
    return [];
  }

  const headers = HEADERS[sheetName];
  return sheet.getRange(2, 1, lastRow - 1, headers.length).getValues().map(row => {
    const result = {};
    headers.forEach((header, index) => {
      result[header] = row[index];
    });
    return result;
  });
}

function formatAttendance(row) {
  return {
    type: row.Type,
    date: formatDateValue(row.Date),
    time: row.Time,
    latitude: row.Latitude,
    longitude: row.Longitude,
    photoUrl: row.PhotoURL
  };
}

function formatLeaveRequest(row) {
  return {
    requestId: row.RequestID,
    timestamp: formatDateValue(row.Timestamp),
    employeeId: row.EmployeeID,
    name: row.Name,
    type: row.Type,
    startDate: formatDateValue(row.StartDate),
    endDate: formatDateValue(row.EndDate),
    reason: row.Reason,
    status: row.Status
  };
}

function formatDateValue(value) {
  if (Object.prototype.toString.call(value) === '[object Date]') {
    return Utilities.formatDate(value, TZ, 'yyyy-MM-dd');
  }
  return String(value || '');
}

function countWorkingDays(startDate, endDate) {
  const start = parseDate(startDate);
  const end = parseDate(endDate);
  let count = 0;

  for (let date = new Date(start); date <= end; date.setDate(date.getDate() + 1)) {
    if (date.getDay() !== 0 && date.getDay() !== 6) {
      count++;
    }
  }
  return count;
}

function parseDate(value) {
  const parts = String(value).split('-').map(Number);
  return new Date(parts[0], parts[1] - 1, parts[2]);
}

function isValidDate(value) {
  return /^\d{4}-\d{2}-\d{2}$/.test(value) && !isNaN(parseDate(value).getTime());
}

function todayString() {
  return Utilities.formatDate(new Date(), TZ, 'yyyy-MM-dd');
}

function hashPassword(password) {
  const digest = Utilities.computeDigest(Utilities.DigestAlgorithm.SHA_256, String(password));
  return digest.map(byte => ('0' + (byte & 0xff).toString(16)).slice(-2)).join('');
}
