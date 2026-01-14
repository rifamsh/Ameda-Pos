<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'Courier', monospace; font-size: 12px; }
        .text-center { text-align: center; }
        hr { border-top: 1px dashed #000; }
        table { width: 100%; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <div class="text-center">
        <h3>AMEDA POS</h3>
        <p>Jl. Jenderal Sudirman No. 123</p>
        <hr>
    </div>
    <p>ID: {{ $transaction->id }}<br>
       Kasir: {{ $transaction->user->name }}<br>
       Waktu: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>
    <hr>
    <table>
        @foreach($transaction->details as $item)
        <tr>
            <td>{{ $item->product->name }} x {{ $item->quantity }}</td>
            <td align="right">{{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    <table>
        <tr class="total">
            <td>TOTAL</td>
            <td align="right">Rp {{ number_format($transaction->total_price) }}</td>
        </tr>
        <tr>
            <td>TUNAI</td>
            <td align="right">Rp {{ number_format($transaction->cash_amount) }}</td>
        </tr>
        <tr>
            <td>KEMBALI</td>
            <td align="right">Rp {{ number_format($transaction->cash_amount - $transaction->total_price) }}</td>
        </tr>
    </table>
    <hr>
    <div class="text-center">
        <p>Terima Kasih Atas Kunjungan Anda!</p>
    </div>
</body>
</html>