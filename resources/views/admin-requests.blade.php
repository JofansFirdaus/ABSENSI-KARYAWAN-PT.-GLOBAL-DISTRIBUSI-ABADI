<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Approval Cuti | PT Global Distribusi Abadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    @include('partials.secondary-dashboard-styles')
    <style>
        .approval-actions { display: flex; gap: 8px; }
        .approval-button {
            display: inline-flex;
            min-height: 34px;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 11px;
            border: 0;
            border-radius: 8px;
            background: #32966b;
            color: #fff;
            font-size: 10px;
            font-weight: 700;
        }
        .approval-button.reject { background: #c45050; }
        .approval-button:hover { filter: brightness(.95); }
    </style>
</head>
<body>
    <div class="app">
        @include('partials.sidebar')

        <main class="main">
            @include('partials.dashboard-topbar', ['pageTitle' => 'Approval Cuti'])

            <div class="content">
                <div class="page-heading">
                    <div>
                        <h1>Approval pengajuan</h1>
                        <p>Tinjau pengajuan cuti dan izin dari seluruh karyawan.</p>
                    </div>
                    <div class="date-chip"><i class="bi bi-shield-check"></i>Portal admin</div>
                </div>

                <section class="schedule-summary" aria-label="Ringkasan approval">
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-hourglass-split"></i></span>
                        <span class="summary-copy"><small>Menunggu approval</small><strong>{{ $pendingCount }} pengajuan</strong></span>
                    </article>
                    <article class="card summary-card">
                        <span class="summary-icon"><i class="bi bi-check2-circle"></i></span>
                        <span class="summary-copy"><small>Sudah disetujui</small><strong>{{ $approvedCount }} pengajuan</strong></span>
                    </article>
                </section>

                <div class="section-heading">
                    <h2>Daftar pengajuan karyawan</h2>
                </div>
                <section class="card table-card" aria-label="Tabel approval pengajuan">
                    <div class="data-table-wrapper">
                        <table class="data-table wide">
                            <thead>
                                <tr>
                                    <th>Karyawan</th>
                                    <th>Jenis</th>
                                    <th>Tanggal</th>
                                    <th>Alasan</th>
                                    <th>Status</th>
                                    <th>Aksi admin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($leaveRequests as $leaveRequest)
                                    @php
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                        ][$leaveRequest->status] ?? '';
                                    @endphp
                                    <tr>
                                        <td class="table-person">
                                            <strong>{{ $leaveRequest->session_key }}</strong>
                                            <small>Diajukan {{ $leaveRequest->created_at->format('d M Y H:i') }}</small>
                                        </td>
                                        <td>{{ ucfirst($leaveRequest->type) }}</td>
                                        <td>{{ $leaveRequest->start_date->format('d M Y') }} – {{ $leaveRequest->end_date->format('d M Y') }}</td>
                                        <td>{{ $leaveRequest->reason }}</td>
                                        <td><span class="status-label {{ $statusClass }}">{{ ucfirst($leaveRequest->status) }}</span></td>
                                        <td>
                                            @if ($leaveRequest->status === 'pending')
                                                <div class="approval-actions">
                                                    <form action="{{ route('admin.requests.approve', $leaveRequest) }}" method="POST">
                                                        @csrf
                                                        <button class="approval-button" type="submit"><i class="bi bi-check-lg"></i>Setujui</button>
                                                    </form>
                                                    <form action="{{ route('admin.requests.reject', $leaveRequest) }}" method="POST">
                                                        @csrf
                                                        <button class="approval-button reject" type="submit"><i class="bi bi-x-lg"></i>Tolak</button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="table-caption" style="padding:0;border:0;">Sudah diproses</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="padding:28px;text-align:center;color:#78859d;">Belum ada pengajuan cuti atau izin.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </main>
    </div>

    @include('partials.notice')
    @include('partials.mobile-sidebar-script')
</body>
</html>
