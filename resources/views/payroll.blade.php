<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Penggajian | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @include('partials.secondary-dashboard-styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Penggajian'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Penggajian</h1>
                        <p>Ringkasan dan riwayat gaji bulanan karyawan.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-calendar3"></i>Periode November 2026</div>
                </div>

                <section class="schedule-summary" aria-label="Ringkasan penggajian">
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-wallet2"></i></span>
                        <span class="summary-copy"><small>Total gaji bersih (data contoh)</small><strong>Rp {{ number_format($payrollTotal, 0, ',', '.') }}</strong></span>
                    </article>
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-hourglass-split"></i></span>
                        <span class="summary-copy"><small>Menunggu proses</small><strong>{{ $pendingPayrollCount }} pembayaran</strong></span>
                    </article>
                </section>

                <div class="section-heading">
                    <h2>Rincian penggajian</h2>
                </div>
                <section class="card table-card" aria-label="Tabel penggajian karyawan">
                    <div class="data-table-wrapper">
                        <table class="data-table wide">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Periode</th>
                                    <th>Gaji pokok</th>
                                    <th>Tunjangan</th>
                                    <th>Potongan</th>
                                    <th>Gaji bersih</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payrollRecords as $record)
                                    <tr>
                                        <td class="table-person"><strong>{{ $record['name'] }}</strong></td>
                                        <td>{{ $record['period'] }}</td>
                                        <td class="currency">Rp {{ number_format($record['base_salary'], 0, ',', '.') }}</td>
                                        <td class="currency">Rp {{ number_format($record['allowance'], 0, ',', '.') }}</td>
                                        <td class="currency">Rp {{ number_format($record['deduction'], 0, ',', '.') }}</td>
                                        <td class="currency"><strong>Rp {{ number_format($record['net_salary'], 0, ',', '.') }}</strong></td>
                                        <td>
                                            <span class="status-label {{ $record['status'] === 'Dibayar' ? 'success' : 'warning' }}">
                                                {{ $record['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="table-caption">Angka penggajian di halaman ini hanya data contoh, bukan data payroll aktual.</p>
                </section>
            </div>
        </main>
    </div>

    @include('partials.notice')
    @include('partials.mobile-sidebar-script')
</body>
</html>
