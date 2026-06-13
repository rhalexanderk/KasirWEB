<!DOCTYPE html>
<html>
<head>
    <title>Detail Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Detail Transaksi #{{ $trx->id }}</h2>

<p>Total: Rp {{ number_format($trx->total) }}</p>
<p>Cash: Rp {{ number_format($trx->cash) }}</p>
<p>Kembalian: Rp {{ number_format($trx->change) }}</p>

<hr>

<table class="table table-bordered">
    <tr>
        <th>Produk</th>
        <th>Qty</th>
        <th>Harga</th>
        <th>Subtotal</th>
    </tr>

    @foreach($trx->items as $item)
    <tr>
        <td>{{ $item->product->name ?? '-' }}</td>
        <td>{{ $item->qty }}</td>
        <td>Rp {{ number_format($item->price) }}</td>
        <td>Rp {{ number_format($item->subtotal) }}</td>
    </tr>
    @endforeach
</table>

<a href="/transactions" class="btn btn-primary">Kembali</a>

</body>
</html>