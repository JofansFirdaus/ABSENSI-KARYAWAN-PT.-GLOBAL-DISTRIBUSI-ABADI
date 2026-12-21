<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Jadwal Kerja | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @include('partials.secondary-dashboard-styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Jadwal Kerja'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Jadwal kerja</h1>
                        <p>Jam kerja mingguan Anda di PT Global Distribusi Abadi.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-calendar3"></i>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
                </div>

                <section class="schedule-summary" aria-label="Ringkasan jadwal">
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-calendar-week"></i></span>
                        <span class="summary-copy"><small>Hari kerja per minggu</small><strong>{{ $workingDayCount }} hari</strong></span>
                    </article>
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-clock"></i></span>
                        <span class="summary-copy"><small>Jam kerja standar</small><strong>08.00–17.00</strong></span>
                    </article>
                </section>

                <div class="section-heading">
                    <h2>Jadwal mingguan</h2>
                </div>
                <section class="schedule-grid" aria-label="Rincian jadwal mingguan">
                    @foreach ($weekSchedules as $schedule)
                        <article class="card schedule-day {{ $schedule['is_working'] ? '' : 'off' }}">
                            <h3 class="schedule-day-name">{{ $schedule['day'] }}</h3>
                            @if ($schedule['is_working'])
                                <div class="schedule-time"><i class="bi bi-clock"></i>{{ $schedule['start_time'] }}–{{ $schedule['end_time'] }}</div>
                                <span class="day-state">Hari kerja</span>
                            @else
                                <div class="schedule-time"><i class="bi bi-moon"></i>Jadwal libur</div>
                                <span class="day-state">Libur</span>
                            @endif
                        </article>
                    @endforeach
                </section>

                <div class="section-heading">
                    <h2>Jadwal karyawan</h2>
                </div>
                <section class="card table-card" aria-label="Contoh tabel jadwal karyawan">
                    <div class="data-table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Divisi</th>
                                    <th>Hari kerja</th>
                                    <th>Jam kerja</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sampleShiftRows as $row)
                                    <tr>
                                        <td class="table-person"><strong>{{ $row['name'] }}</strong></td>
                                        <td>{{ $row['department'] }}</td>
                                        <td>{{ $row['days'] }}</td>
                                        <td>{{ $row['hours'] }}</td>
                                        <td><span class="status-label success">{{ $row['status'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="table-caption">Data contoh untuk demonstrasi tampilan jadwal.</p>
                </section>

                <div class="card schedule-note">
                    <strong>Informasi:</strong> Jadwal ini mengikuti pengaturan kerja standar. Hubungi atasan atau tim HR jika terdapat perubahan jadwal.
                </div>
            </div>
        </main>
    </div>

    @include('partials.notice')
    @include('partials.mobile-sidebar-script')
</body>
</html>
