<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Tim Saya | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @include('partials.secondary-dashboard-styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Tim Saya'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Tim saya</h1>
                        <p>Lihat anggota tim, divisi, dan status kehadiran hari ini.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-geo-alt"></i>Bekasi Kota</div>
                </div>

                <section class="schedule-summary" aria-label="Ringkasan tim">
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-people"></i></span>
                        <span class="summary-copy"><small>Anggota aktif (data contoh)</small><strong>{{ $activeMembers }} orang</strong></span>
                    </article>
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-person-check"></i></span>
                        <span class="summary-copy"><small>Hadir hari ini</small><strong>{{ $presentMembers }} orang</strong></span>
                    </article>
                </section>

                <div class="section-heading">
                    <h2>Daftar anggota tim</h2>
                </div>
                <section class="card table-card" aria-label="Tabel anggota tim">
                    <div class="data-table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Divisi</th>
                                    <th>Jabatan</th>
                                    <th>Kehadiran</th>
                                    <th>Status karyawan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($teamMembers as $member)
                                    @php
                                        $attendanceStatusClass = [
                                            'Hadir' => 'success',
                                            'Terlambat' => 'warning',
                                            'Belum absen' => 'danger',
                                        ][$member['attendance_status']] ?? '';
                                    @endphp
                                    <tr>
                                        <td class="table-person">
                                            <strong>{{ $member['name'] }}</strong>
                                            <small>{{ $member['email'] }}</small>
                                        </td>
                                        <td>{{ $member['department'] }}</td>
                                        <td>{{ $member['position'] }}</td>
                                        <td><span class="status-label {{ $attendanceStatusClass }}">{{ $member['attendance_status'] }}</span></td>
                                        <td><span class="status-label success">{{ $member['employment_status'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="table-caption">Data anggota di halaman ini hanya data contoh untuk demonstrasi.</p>
                </section>
            </div>
        </main>
    </div>

    @include('partials.notice')
    @include('partials.mobile-sidebar-script')
</body>
</html>
