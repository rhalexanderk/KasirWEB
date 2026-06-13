<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

<h2>Laporan Penjualan</h2>

<form method="GET" class="row mb-3">

    <div class="col">
        <input type="date" name="start_date" class="form-control">
    </div>

    <div class="col">
        <input type="date" name="end_date" class="form-control">
    </div>

    <div class="col">
        <button class="btn btn-primary">Filter</button>
    </div>

    <div class="col">
        <a 
            href="/report/pdf?start_date={{ request('start_date') }}&end_date={{ request('end_date') }}"
            class="btn btn-success"
            target="_blank">
            Export PDF
        </a>
    </div>

</form>

<h4>Total: Rp {{ number_format($total) }}</h4>

<table class="table table-bordered">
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