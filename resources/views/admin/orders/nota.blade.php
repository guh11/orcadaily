<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $order->invoice_number }}</title>

    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; background: #f3f4f6; color: #111; margin: 0; }
        .actions { text-align: center; padding: 16px; }
        .actions a, .actions button {
            display: inline-block; padding: 8px 18px; margin: 0 4px; border-radius: 6px;
            border: 1px solid #4e73df; background: #4e73df; color: #fff;
            font-size: 14px; text-decoration: none; cursor: pointer;
        }
        .actions a { background: #fff; color: #4e73df; }

        .nota {
            max-width: 720px; margin: 0 auto 32px; background: #fff;
            border: 1px solid #e5e7eb; border-radius: 10px; padding: 32px;
        }
        .head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; }
        .brand { font-size: 24px; font-weight: 700; }
        .muted { color: #6b7280; font-size: 13px; }
        .title { font-size: 18px; font-weight: 700; color: #4e73df; text-align: right; }
        hr { border: 0; border-top: 1px solid #e5e7eb; margin: 20px 0; }

        .info { display: flex; justify-content: space-between; gap: 24px; }
        .info > div { flex: 1; font-size: 14px; line-height: 1.5; }
        .info .right { text-align: right; }

        table { width: 100%; border-collapse: collapse; margin-top: 16px; font-size: 14px; }
        th { background: #4e73df; color: #fff; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #e5e7eb; }
        .r { text-align: right; }
        .c { text-align: center; }
        tfoot td { border-bottom: 0; }
        .grand td { font-weight: 700; font-size: 16px; border-top: 2px solid #111; }
        .foot { text-align: center; margin-top: 24px; }

        @media print {
            body { background: #fff; }
            .actions { display: none; }
            .nota { border: 0; margin: 0; padding: 0; max-width: 100%; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="actions">
        <a href="{{ route('admin.orders.show', $order) }}">Kembali</a>
        <button onclick="window.print()">Cetak Nota</button>
    </div>

    <div class="nota">
        <div class="head">
            <div>
                <div class="brand">Orca Daily</div>
                <div class="muted">Frozen Food UMKM, Batam</div>
            </div>
            <div>
                <div class="title">NOTA PESANAN</div>
                <div class="r"><strong>{{ $order->invoice_number }}</strong></div>
                <div class="muted r">{{ $order->created_at->format('d M Y, H:i') }}</div>
            </div>
        </div>

        <hr>

        <div class="info">
            <div>
                <div class="muted">Dikirim kepada</div>
                <strong>{{ $order->customer_name }}</strong><br>
                {{ $order->customer_phone }}<br>
                {{ $order->customer_email }}<br>
                {{ $order->shipping_address }}
            </div>
            <div class="right">
                <div class="muted">Status</div>
                <strong>{{ $order->status_label }}</strong>
                <div class="muted" style="margin-top: 8px;">Catatan</div>
                {{ $order->notes ?: '-' }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="r">Harga</th>
                    <th class="c">Qty</th>
                    <th class="r">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Produk tidak tersedia' }}</td>
                    <td class="r">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                    <td class="c">{{ $item->quantity }}</td>
                    <td class="r">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="r">Subtotal</td>
                    <td class="r">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td colspan="3" class="r">Ongkir</td>
                    <td class="r">Rp {{ number_format($order->shipping_fee, 0, ',', '.') }}</td>
                </tr>
                <tr class="grand">
                    <td colspan="3" class="r">Total</td>
                    <td class="r">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <hr>

        <div class="foot muted">
            Terima kasih sudah berbelanja di Orca Daily.<br>
            Simpan nomor invoice untuk melacak pesananmu di halaman Lacak Pesanan.
        </div>
    </div>

</body>
</html>