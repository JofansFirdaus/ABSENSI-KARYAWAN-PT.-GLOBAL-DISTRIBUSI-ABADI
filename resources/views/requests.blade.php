<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Pengajuan | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @include('partials.secondary-dashboard-styles')
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Pengajuan'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Pengajuan cuti & izin</h1>
                        <p>Kirim pengajuan dan pantau statusnya dari satu halaman.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-geo-alt"></i>Bekasi Kota</div>
                </div>

                <section class="schedule-summary" aria-label="Ringkasan cuti">
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-calendar-heart"></i></span>
                        <span class="summary-copy"><small>Sisa cuti tahun ini</small><strong>{{ $remainingLeaveDays }} hari</strong></span>
                    </article>
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-hourglass-split"></i></span>
                        <span class="summary-copy"><small>Pengajuan menunggu</small><strong>{{ $leaveRequests->where('status', 'pending')->count() }} pengajuan</strong></span>
                    </article>
                </section>

                <section class="requests-layout" aria-label="Form dan riwayat pengajuan">
                    <article class="card request-form-card">
                        <h2 class="card-heading">Buat pengajuan</h2>
                        <form class="request-form" action="{{ route('requests.store') }}" method="POST">
                            @csrf
                            <div class="form-fields">
                                <label class="form-field full">
                                    Jenis pengajuan
                                    <select class="form-input" name="type" required>
                                        <option value="">Pilih jenis</option>
                                        <option value="cuti" {{ old('type') === 'cuti' ? 'selected' : '' }}>Cuti</option>
                                        <option value="izin" {{ old('type') === 'izin' ? 'selected' : '' }}>Izin</option>
                                    </select>
                                    @error('type') <span class="form-error">{{ $message }}</span> @enderror
                                </label>
                                <label class="form-field">
                                    Tanggal mulai
                                    <input class="form-input" type="date" name="start_date" value="{{ old('start_date') }}" min="{{ now()->toDateString() }}" required>
                                    @error('start_date') <span class="form-error">{{ $message }}</span> @enderror
                                </label>
                                <label class="form-field">
                                    Tanggal selesai
                                    <input class="form-input" type="date" name="end_date" value="{{ old('end_date') }}" min="{{ now()->toDateString() }}" required>
                                    @error('end_date') <span class="form-error">{{ $message }}</span> @enderror
                                </label>
                                <label class="form-field full">
                                    Alasan
                                    <textarea class="form-input" name="reason" maxlength="1000" placeholder="Jelaskan alasan pengajuan Anda..." required>{{ old('reason') }}</textarea>
                                    @error('reason') <span class="form-error">{{ $message }}</span> @enderror
                                </label>
                            </div>
                            <div class="form-actions">
                                <button class="form-button" type="submit"><i class="bi bi-send"></i>Kirim pengajuan</button>
                            </div>
                        </form>
                    </article>

                    <article class="card request-list-card">
                        <h2 class="card-heading">Riwayat pengajuan</h2>
                        <div class="request-list">
                            @forelse ($leaveRequests as $leaveRequest)
                                <div class="request-item">
                                    <div class="request-item-top">
                                        <div>
                                            <h3 class="request-type">{{ ucfirst($leaveRequest->type) }}</h3>
                                            <p class="request-dates">{{ $leaveRequest->start_date->format('d M Y') }} – {{ $leaveRequest->end_date->format('d M Y') }}</p>
                                        </div>
                                        <span class="request-status {{ $leaveRequest->status }}">{{ ucfirst($leaveRequest->status) }}</span>
                                    </div>
                                    <p class="request-reason">{{ $leaveRequest->reason }}</p>
                                </div>
                            @empty
                                <div class="empty-state">Belum ada pengajuan. Pengajuan yang Anda kirim akan tampil di sini.</div>
                            @endforelse
                        </div>
                    </article>
                </section>

                <div class="section-heading">
                    <h2>Contoh pengajuan tim</h2>
                </div>
                <section class="card table-card" aria-label="Contoh tabel pengajuan karyawan">
                    <div class="data-table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sampleRequests as $sampleRequest)
                                    @php
                                        $statusClass = $sampleRequest['status'] === 'Disetujui'
                                            ? 'success'
                                            : ($sampleRequest['status'] === 'Ditolak' ? 'danger' : 'warning');
                                    @endphp
                                    <tr>
                                        <td class="table-person"><strong>{{ $sampleRequest['name'] }}</strong></td>
                                        <td>{{ $sampleRequest['type'] }}</td>
                                        <td>{{ $sampleRequest['dates'] }}</td>
                                        <td>{{ $sampleRequest['reason'] }}</td>
                                        <td><span class="status-label {{ $statusClass }}">{{ $sampleRequest['status'] }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="table-caption">Data contoh untuk demonstrasi status pengajuan.</p>
                </section>
            </div>
        </main>
    </div>

    @include('partials.notice')
    @include('partials.mobile-sidebar-script')
</body>
</html>
