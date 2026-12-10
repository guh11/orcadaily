@extends('layouts.admin')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
@php
    $currentTab = request('status', 'all');
    $tabs = [
        'all'                  => "Semua ({$stats['all']})",
        'waiting_verification' => "Menunggu Verifikasi ({$stats['waiting_verification']})",
        'paid'                 => "Terverifikasi ({$stats['paid']})",
        'rejected'             => "Tidak Valid ({$stats['rejected']})",
    ];
    $statusBadge = [
        'paid'                 => ['Valid / Lunas', 'badge-success'],
        'waiting_verification' => ['Menunggu Verifikasi', 'badge-warning'],
        'rejected'             => ['Tidak Valid', 'badge-danger'],
    ];
@endphp

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 mb-1 text-gray-800">Konfirmasi Pembayaran</h1>
        <p class="mb-0 text-muted small">Daftar bukti transfer Bank &amp; QRIS masuk untuk diverifikasi Admin</p>
    </div>

    <form action="{{ route('admin.payments.cleanup') }}" method="POST" class="mt-2 mt-sm-0"
          onsubmit="return confirm('Hapus semua data dan file bukti transfer yang Tidak Valid atau Kadaluwarsa (>24 jam)?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm shadow-sm">
            <i class="fas fa-broom fa-sm mr-1"></i> Hapus Bukti Tidak Valid / Kadaluwarsa
        </button>
    </form>
</div>

@include('admin.partials.alerts')

{{-- Tab filter status --}}
<div class="d-flex flex-wrap mb-3" style="gap: 8px;">
    @foreach ($tabs as $key => $label)
        <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['status' => $key])) }}"
           class="btn btn-sm {{ $currentTab === $key ? 'btn-primary' : 'btn-outline-success bg-white' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="form-row align-items-center">
            <input type="hidden" name="status" value="{{ $currentTab }}">
            <div class="col-md-5 mb-2 mb-md-0">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm"
                       placeholder="Cari No. Invoice atau Nama Pemesan...">
            </div>
            <div class="col-md-4 mb-2 mb-md-0">
                <select name="method" class="custom-select custom-select-sm">
                    <option value="all">Semua Metode</option>
                    <option value="bank_transfer" @selected(request('method') === 'bank_transfer')>Transfer Bank</option>
                    <option value="qris" @selected(request('method') === 'qris')>QRIS</option>
                </select>
            </div>
            <div class="col-md-3 d-flex" style="gap: 8px;">
                <button type="submit" class="btn btn-primary btn-sm flex-fill">
                    <i class="fas fa-search fa-sm mr-1"></i> Filter
                </button>
                @if (request()->filled('search') || (request()->filled('method') && request('method') !== 'all'))
                    <a href="{{ route('admin.payments.index', ['status' => $currentTab]) }}" class="btn btn-light btn-sm border">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0" width="100%" cellspacing="0">
                <thead class="thead-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pemesan</th>
                        <th>Metode</th>
                        <th class="text-right">Total Tagihan</th>
                        <th>Bukti Transfer</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        @php
                            [$label, $badgeClass] = $statusBadge[$payment->status] ?? ['Unpaid', 'badge-secondary'];
                            $proofUrl = $payment->payment_proof ? asset('storage/' . $payment->payment_proof) : null;
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div class="font-weight-bold text-gray-800">{{ $payment->order->invoice_number ?? '-' }}</div>
                                <small class="text-muted">{{ $payment->created_at?->format('d M Y, H:i') }}</small>
                            </td>
                            <td>
                                <div class="font-weight-bold text-gray-800">{{ $payment->order->customer_name ?? '-' }}</div>
                                <small class="text-muted">{{ $payment->order->customer_phone ?? '' }}</small>
                            </td>
                            <td class="text-nowrap">
                                <span class="badge badge-light border text-uppercase">
                                    {{ str_replace('_', ' ', $payment->payment_method) }}
                                </span>
                            </td>
                            <td class="text-right font-weight-bold text-nowrap">
                                Rp {{ number_format($payment->order->grand_total ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-nowrap">
                                @if ($proofUrl)
                                    <div class="d-flex align-items-center" style="gap: 10px;">
                                        <img src="{{ $proofUrl }}" alt="Bukti transfer {{ $payment->order->invoice_number ?? '' }}" class="proof-thumb">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-success"
                                                data-verify-btn
                                                data-action="{{ route('admin.payments.updateStatus', $payment) }}"
                                                data-img="{{ $proofUrl }}"
                                                data-invoice="{{ $payment->order->invoice_number ?? '-' }}"
                                                data-total="{{ number_format($payment->order->grand_total ?? 0, 0, ',', '.') }}"
                                                data-status="{{ $payment->status }}"
                                                data-notes="{{ $payment->notes ?? '' }}">
                                            <i class="fas fa-check-double fa-sm mr-1"></i> Verifikasi
                                        </button>
                                    </div>
                                @else
                                    <span class="text-muted small font-italic">Belum ada bukti</span>
                                @endif
                            </td>
                            <td class="text-nowrap">
                                <span class="badge {{ $badgeClass }}">{{ $label }}</span>
                            </td>
                            <td class="text-right text-nowrap">
                                <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus permanen data pembayaran dan file bukti transfer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data konfirmasi pembayaran masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($payments->hasPages())
            <div class="mt-3 d-flex justify-content-end">
                {{ $payments->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Verifikasi Bukti Transfer --}}
<div class="modal fade" id="verifyModal" tabindex="-1" role="dialog" aria-labelledby="modalInvoiceTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title font-weight-bold text-gray-800" id="modalInvoiceTitle">Verifikasi Bukti Transfer</h5>
                    <small class="text-muted" id="modalTotalTagihan"></small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="bg-light p-3 text-center border-bottom">
                <img id="modalProofImg" src="" alt="Bukti Transfer" class="img-fluid rounded" style="max-height: 320px; object-fit: contain;">
            </div>

            <form id="verifyForm" method="POST">
                @csrf
                @method('PATCH')
                <div class="modal-body">
                    <div class="form-group">
                        <label for="modalStatusSelect">Update Status Konfirmasi</label>
                        <select name="status" id="modalStatusSelect" class="form-control">
                            <option value="waiting_verification">Menunggu Verifikasi</option>
                            <option value="paid">Valid / Lunas (Terima Pembayaran)</option>
                            <option value="rejected">Tidak Valid / Ditolak</option>
                        </select>
                    </div>
                    <div class="form-group mb-0">
                        <label for="modalNotesInput">Catatan Admin <span class="text-muted font-weight-normal">(opsional, tampil jika ditolak)</span></label>
                        <input type="text" name="notes" id="modalNotesInput" class="form-control"
                               placeholder="Contoh: Nominal transfer kurang / Foto buram">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save fa-sm mr-1"></i> Simpan Status
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-verify-btn]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                document.getElementById('verifyForm').action = btn.getAttribute('data-action');
                document.getElementById('modalProofImg').src = btn.getAttribute('data-img');
                document.getElementById('modalInvoiceTitle').textContent = 'Invoice: ' + btn.getAttribute('data-invoice');
                document.getElementById('modalTotalTagihan').textContent = 'Tagihan: Rp ' + btn.getAttribute('data-total');
                document.getElementById('modalStatusSelect').value = btn.getAttribute('data-status');
                document.getElementById('modalNotesInput').value = btn.getAttribute('data-notes') || '';
                $('#verifyModal').modal('show');
            });
        });
    });
</script>
@endpush
