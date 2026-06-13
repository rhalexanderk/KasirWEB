<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
</head>
<body>

<h2>Laporan Penjualan</h2>

<p>Total Semua Penjualan: Rp {{ number_format($total) }}</p>

<hr>

<table width="100%" border="1" cellpadding="5">
    <tr>
        <th>ID</th>
        <th>Total</th>
        <th>Cash</th>
        <th>Kembalian</th>
        <th>Tanggal</th>
    </tr>

    @foreach($transactions as $trx)
    <tr>
        <td>{{ $trx->id }}</td>
        <td>{{ number_format($trx->total) }}</td>
        <td>{{ number_format($trx->cash) }}</td>
        <td>{{ number_format($trx->change) }}</td>
        <td>{{ $trx->created_at }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>