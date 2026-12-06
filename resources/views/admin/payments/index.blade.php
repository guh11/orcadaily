@extends('layouts.admin')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<style>
    .od-pay-wrap { padding: 4px 0 32px; }
    .od-pay-header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 20px; }
    .od-pay-title { font-size: 24px; font-weight: 700; color: #1f2937; margin: 0 0 4px; }
    .od-pay-sub { font-size: 13px; color: #6b7280; margin: 0; }
    .od-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 9px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; border: 1px solid transparent; cursor: pointer; text-decoration: none; transition: 0.15s; }
    .od-btn-primary { background: #14532d; color: #ffffff !important; }
    .od-btn-primary:hover { background: #166534; }
    .od-btn-danger { background: #dc2626; color: #ffffff !important; }
    .od-btn-danger:hover { background: #b91c1c; }
    .od-btn-outline-green { background: #ecfdf5; color: #14532d !important; border-color: #a7f3d0; padding: 6px 12px; font-size: 12px; }
    .od-btn-outline-green:hover { background: #d1fae5; }
    .od-btn-outline-red { background: #fef2f2; color: #dc2626 !important; border-color: #fecaca; padding: 6px 12px; font-size: 12px; }
    .od-btn-outline-red:hover { background: #fee2e2; }
    .od-btn-secondary { background: #f3f4f6; color: #374151 !important; border-color: #d1d5db; }
    .od-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; padding: 12px 16px; border-radius: 10px; font-size: 13px; font-weight: 500; margin-bottom: 16px; }
    .od-tabs { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
    .od-tab { padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid #e5e7eb; background: #ffffff; color: #4b5563; }
    .od-tab.active { background: #14532d; color: #ffffff; border-color: #14532d; }
    .od-card { background: #ffffff; border-radius: 14px; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.04); overflow: hidden; }
    .od-filter-bar { padding: 16px; border-bottom: 1px solid #f3f4f6; display: flex; flex-wrap: wrap; gap: 10px; }
    .od-input, .od-select { padding: 9px 14px; border-radius: 10px; border: 1px solid #d1d5db; font-size: 13px; color: #1f2937; outline: none; background: #ffffff; }
    .od-input { flex: 1; min-width: 220px; }
    .od-input:focus, .od-select:focus { border-color: #14532d; }
    .od-table-wrap { overflow-x: auto; }
    .od-table { width: 100%; border-collapse: collapse; text-align: left; font-size: 13px; }
    .od-table th { background: #f9fafb; color: #6b7280; font-size: 11px; text-transform: uppercase; letter-spacing: 0.04em; padding: 12px 16px; border-bottom: 1px solid #e5e7eb; }
    .od-table td { padding: 14px 16px; border-bottom: 1px solid #f3f4f6; color: #1f2937; vertical-align: middle; }
    .od-table tr:hover td { background: #f9fafb; }
    .od-badge { display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
    .od-badge-paid { background: #dcfce7; color: #166534; }
    .od-badge-wait { background: #fef3c7; color: #92400e; }
    .od-badge-reject { background: #fee2e2; color: #991b1b; }
    .od-badge-unpaid { background: #f3f4f6; color: #4b5563; }
    .od-badge-method { background: #ecfdf5; color: #14532d; border-radius: 6px; text-transform: uppercase; }
    .od-modal-backdrop { position: fixed; inset: 0; background: rgba(0,0,0,0.65); z-index: 9999; display: none; align-items: center; justify-content: center; padding: 16px; }
    .od-modal-box { background: #ffffff; border-radius: 16px; max-width: 480px; width: 100%; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.2); }
    .od-modal-head { padding: 14px 18px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center; }
    .od-modal-img-area { background: #f3f4f6; padding: 16px; text-align: center; max-height: 340px; overflow-y: auto; }
    .od-modal-img-area img { max-width: 100%; max-height: 300px; border-radius: 8px; object-fit: contain; }
    .od-modal-body { padding: 16px 18px; display: flex; flex-direction: column; gap: 12px; }
    .od-modal-foot { padding: 12px 18px; border-top: 1px solid #e5e7eb; display: flex; justify-content: flex-end; gap: 8px; }
</style>

<div class="od-pay-wrap">
    <!-- Header -->
    <div class="od-pay-header">
        <div>
            <h1 class="od-pay-title">Konfirmasi Pembayaran</h1>
            <p class="od-pay-sub">Daftar bukti transfer Bank &amp; QRIS masuk untuk diverifikasi Admin</p>
        </div>

        <form action="{{ route('admin.payments.cleanup') }}" method="POST"
              onsubmit="return confirm('Hapus semua data dan file bukti transfer yang Tidak Valid atau Kadaluwarsa (>24 jam)?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="od-btn od-btn-danger">
                Hapus Bukti Tidak Valid / Kadaluwarsa
            </button>
        </form>
    </div>

    @if(session('success'))
        <div class="od-alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Tab Status -->
    <div class="od-tabs">
        @php
            $tabs = [
                'all'                  => "Semua ({$stats['all']})",
                'waiting_verification' => "Menunggu Verifikasi ({$stats['waiting_verification']})",
                'paid'                 => "Terverifikasi ({$stats['paid']})",
                'rejected'             => "Tidak Valid ({$stats['rejected']})",
            ];
            $currentTab = request('status', 'all');
        @endphp
        @foreach($tabs as $key => $label)
            <a href="{{ route('admin.payments.index', array_merge(request()->query(), ['status' => $key])) }}"
               class="od-tab {{ $currentTab === $key ? 'active' : '' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <!-- Search & Filter Metode + Tabel -->
    <div class="od-card">
        <form method="GET" action="{{ route('admin.payments.index') }}" class="od-filter-bar">
            <input type="hidden" name="status" value="{{ $currentTab }}">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari No. Invoice atau Nama Pemesan..."
                   class="od-input">
            <select name="method" class="od-select">
                <option value="all">Semua Metode</option>
                <option value="bank_transfer" {{ request('method') === 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="qris" {{ request('method') === 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
            <button type="submit" class="od-btn od-btn-primary">Filter</button>
        </form>

        <div class="od-table-wrap">
            <table class="od-table">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pemesan</th>
                        <th>Metode</th>
                        <th>Total Tagihan</th>
                        <th>Foto Bukti TF</th>
                        <th>Status</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $payment)
                        <tr>
                            <td>
                                <div style="font-weight: 700;">{{ $payment->order->invoice_number ?? '-' }}</div>
                                <div style="font-size: 11px; color: #9ca3af;">{{ $payment->created_at?->format('d M Y, H:i') }}</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">{{ $payment->order->customer_name ?? '-' }}</div>
                                <div style="font-size: 12px; color: #6b7280;">{{ $payment->order->customer_phone ?? '' }}</div>
                            </td>
                            <td>
                                <span class="od-badge od-badge-method">
                                    {{ str_replace('_', ' ', $payment->payment_method) }}
                                </span>
                            </td>
                            <td style="font-weight: 700;">
                                Rp {{ number_format($payment->order->grand_total ?? 0, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($payment->payment_proof)
                                    <button type="button"
                                            onclick="openVerifyModal({{ $payment->id }}, '{{ asset('storage/' . $payment->payment_proof) }}', '{{ $payment->order->invoice_number ?? '' }}', '{{ number_format($payment->order->grand_total ?? 0, 0, ',', '.') }}', '{{ $payment->status }}', '{{ addslashes($payment->notes ?? '') }}')"
                                            class="od-btn od-btn-outline-green">
                                        Verifikasi Foto
                                    </button>
                                @else
                                    <span style="font-size: 12px; color: #9ca3af; font-style: italic;">Belum ada bukti</span>
                                @endif
                            </td>
                            <td>
                                @if($payment->status === 'paid')
                                    <span class="od-badge od-badge-paid">Valid / Lunas</span>
                                @elseif($payment->status === 'waiting_verification')
                                    <span class="od-badge od-badge-wait">Menunggu Verifikasi</span>
                                @elseif($payment->status === 'rejected')
                                    <span class="od-badge od-badge-reject">Tidak Valid</span>
                                @else
                                    <span class="od-badge od-badge-unpaid">Unpaid</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <form action="{{ route('admin.payments.destroy', $payment) }}" method="POST" style="display: inline;"
                                      onsubmit="return confirm('Hapus permanen data pembayaran dan file bukti transfer ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="od-btn od-btn-outline-red">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 36px 16px; color: #9ca3af;">
                                Belum ada data konfirmasi pembayaran masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div style="padding: 14px 16px; border-top: 1px solid #f3f4f6;">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Verifikasi Bukti Transfer & Update Status -->
<div id="verifyModal" class="od-modal-backdrop" onclick="if(event.target === this) closeVerifyModal()">
    <div class="od-modal-box">
        <div class="od-modal-head">
            <div>
                <div style="font-weight: 700; font-size: 15px; color: #111827;" id="modalInvoiceTitle">Verifikasi Bukti Transfer</div>
                <div style="font-size: 12px; color: #6b7280;" id="modalTotalTagihan"></div>
            </div>
            <button type="button" onclick="closeVerifyModal()" style="background: none; border: none; font-size: 22px; cursor: pointer; color: #6b7280;">&times;</button>
        </div>

        <div class="od-modal-img-area">
            <img id="modalProofImg" src="" alt="Bukti Transfer">
        </div>

        <form id="verifyForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="od-modal-body">
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Update Status Konfirmasi</label>
                    <select name="status" id="modalStatusSelect" class="od-select" style="width: 100%;">
                        <option value="waiting_verification">Menunggu Verifikasi</option>
                        <option value="paid">Valid / Lunas (Terima Pembayaran)</option>
                        <option value="rejected">Tidak Valid / Ditolak</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 4px;">Catatan Admin (opsional, tampil jika ditolak)</label>
                    <input type="text" name="notes" id="modalNotesInput" class="od-input" style="width: 100%; box-sizing: border-box;"
                           placeholder="Contoh: Nominal transfer kurang / Foto buram">
                </div>
            </div>
            <div class="od-modal-foot">
                <button type="button" class="od-btn od-btn-secondary" onclick="closeVerifyModal()">Batal</button>
                <button type="submit" class="od-btn od-btn-primary">Simpan Status</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openVerifyModal(id, imgUrl, invoice, total, status, notes) {
        document.getElementById('verifyForm').action = "{{ url('admin/konfirmasi-pembayaran') }}/" + id + "/status";
        document.getElementById('modalProofImg').src = imgUrl;
        document.getElementById('modalInvoiceTitle').innerText = 'Invoice: ' + invoice;
        document.getElementById('modalTotalTagihan').innerText = 'Tagihan: Rp ' + total;
        document.getElementById('modalStatusSelect').value = status;
        document.getElementById('modalNotesInput').value = notes;
        document.getElementById('verifyModal').style.display = 'flex';
    }

    function closeVerifyModal() {
        document.getElementById('verifyModal').style.display = 'none';
    }
</script>
@endsection