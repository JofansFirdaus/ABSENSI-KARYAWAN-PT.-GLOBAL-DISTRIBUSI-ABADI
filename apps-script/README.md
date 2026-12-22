# Absensi GDA - Google Apps Script

Versi mandiri berbasis Google Apps Script + Google Sheets.
1
## Deployment

1. Buka [script.google.com](https://script.google.com), pilih **New project**.
2. Buat file `Code.gs` dan salin isi dari `apps-script/Code.gs`.
3. Buat file HTML bernama `Index` dan salin isi dari `apps-script/Index.html`.
4. Buka **Project Settings**, aktifkan **Show appsscript.json manifest**, lalu salin isi `appsscript.json`.
5. Jalankan fungsi `setupDatabase` sekali dari editor Apps Script.
6. Pilih **Deploy > New deployment > Web app**.
7. Set **Execute as: Me** dan **Who has access: Anyone**.
8. Jalankan deployment dan buka URL web app.

Saat pertama kali dijalankan, Apps Script otomatis membuat Google Spreadsheet dan folder foto di Google Drive.

## Integrasi dengan Laravel

Tambahkan URL deployment ke `.env` Laravel:

```env
APPS_SCRIPT_URL=https://script.google.com/macros/s/DEPLOYMENT_ID/exec
```

Kemudian buka `https://ptglobaldistribusiabadi.my.id/absensi-gda`. Aplikasi Apps Script akan dimuat dalam iframe pada domain Laravel, termasuk izin kamera dan GPS.

## Akun demo

- Admin: `ADMIN` / `admin123`
- Karyawan: `EMP001` / `123456`

Segera ubah password demo melalui sheet `Employees` atau ganti fungsi seeding sebelum deployment produksi.

## Struktur sheet

- `Employees`: akun, password hash, role, status aktif.
- `Attendance`: clock-in/out, GPS, dan URL foto.
- `LeaveRequests`: pengajuan cuti/izin dan status.
- `Payroll`: data slip gaji per karyawan.
