<!DOCTYPE html>
<html>
<head>
    <title>Struk</title>

    <style>
        body {
            font-family: monospace;
            width: 300px;
            margin: auto;
        }

        .center { text-align: center; }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
    </style>

</head>

<body>


<div class="center">

    <h3>TOKO KASIR</h3>
    <small>KasirAPP System</small>

</div>



<div class="line"></div>



<p>Invoice: #{{ $trx->id }}</p>
<p>{{ $trx->created_at }}</p>



<div class="line"></div>



@foreach($trx->items as $item)

    <p>
        {{ $item->product->name }}<br>

        {{ $item->qty }} x {{ number_format($item->price) }}
        = {{ number_format($item->subtotal) }}
    </p>

@endforeach



<div class="line"></div>



<p>Total: Rp {{ number_format($trx->total) }}</p>
<p>Cash: Rp {{ number_format($trx->cash) }}</p>
<p>Kembali: Rp {{ number_format($trx->change) }}</p>



<div class="line"></div>



<div class="center">
    <p>Terima kasih 🙏</p>
</div>



<script>
    window.onload = () => window.print();
</script>



</body>
</html>