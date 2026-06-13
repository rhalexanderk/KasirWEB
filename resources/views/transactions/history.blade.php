<!DOCTYPE html>
<html>
<head>
    <title>History Transaksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>History Transaksi</h2>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Total</th>
        <th>Cash</th>
        <th>Change</th>
        <th>Aksi</th>
    </tr>

    @foreach($transactions as $trx)
    <tr>
        <td>{{ $trx->id }}</td>
        <td>Rp {{ number_format($trx->total) }}</td>
        <td>Rp {{ number_format($trx->cash) }}</td>
        <td>Rp {{ number_format($trx->change) }}</td>
        <td>
            <a href="{{ route('transactions.detail', $trx->id) }}" class="btn btn-primary btn-sm">
                Detail
            </a>
        </td>
    </tr>
    @endforeach

</table>

<a href="/cashier" class="btn btn-success">Kembali ke Kasir</a>

</body>
</html>