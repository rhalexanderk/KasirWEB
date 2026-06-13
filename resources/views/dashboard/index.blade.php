<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Dashboard Kasir</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Penjualan Hari Ini</h5>
                <h3>Rp {{ number_format($totalPenjualan) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Transaksi</h5>
                <h3>{{ $totalTransaksi }}</h3>
            </div>
        </div>
    </div>

    <hr>

    <h4>Produk Terlaris</h4>

    <table class="table table-bordered">
        <tr>
            <th>Produk</th>
            <th>Total Terjual</th>
        </tr>

        @foreach($produkTerlaris as $item)
        <tr>
            <td>{{ $products[$item->product_id]->name ?? '-' }}</td>
            <td>{{ $item->total_qty }}</td>
        </tr>
        @endforeach
    </table>

    <a href="/cashier" class="btn btn-success">Ke Kasir</a>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <h4 class="mt-4">Grafik Penjualan Bulanan</h4>

    <canvas id="salesChart"></canvas>

    <script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($penjualanHarian->pluck('tanggal')) !!},
            datasets: [{
                label: 'Penjualan',
                data: {!! json_encode($penjualanHarian->pluck('total')) !!},
                borderWidth: 2,
                fill: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true
                }
            }
        }
    });
    </script>

</body>
</html>