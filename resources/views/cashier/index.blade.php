@extends('layouts.app')

@section('content')


<div class="row g-4">


    <!-- ================= LEFT: PRODUCT ================= -->
    <div class="col-lg-8">


        <!-- BARCODE INPUT -->
        <div class="card mb-3">

            <div class="card-body">

                <label class="form-label">
                    Scan Barcode
                </label>

                <input type="text"
                       id="barcode"
                       class="form-control"
                       placeholder="Scan barcode lalu tekan Enter">

            </div>

        </div>



        <!-- MANUAL ADD -->
        <div class="card mb-3">

            <div class="card-body">


                <form action="{{ route('cashier.add') }}"
                      method="POST">


                    @csrf


                    <div class="mb-3">

                        <label class="form-label">
                            Pilih Produk
                        </label>


                        <select name="product_id"
                                class="form-select">


                            @foreach($products as $product)

                                <option value="{{ $product->id }}">
                                    {{ $product->name }} -
                                    Rp {{ number_format($product->price) }} -
                                    Stok {{ $product->stock }}
                                </option>

                            @endforeach


                        </select>

                    </div>



                    <div class="mb-3">

                        <label class="form-label">
                            Qty
                        </label>

                        <input type="number"
                               name="qty"
                               value="1"
                               class="form-control">

                    </div>



                    <button class="btn btn-success w-100">

                        ➕ Tambah ke Keranjang

                    </button>


                </form>


            </div>

        </div>



        <!-- CART TABLE -->
        <div class="card">

            <div class="card-header bg-white">

                <h5 class="mb-0">
                    🛒 Keranjang
                </h5>

            </div>


            <div class="card-body table-responsive">


                <table class="table table-hover">


                    <thead>

                        <tr>

                            <th>Produk</th>
                            <th>Qty</th>
                            <th>Harga</th>
                            <th>Subtotal</th>
                            <th></th>

                        </tr>

                    </thead>



                    <tbody>


                        @php $total = 0; @endphp


                        @forelse($cart as $item)

                            @php
                                $subtotal = $item['qty'] * $item['price'];
                                $total += $subtotal;
                            @endphp


                            <tr>

                                <td>{{ $item['name'] }}</td>

                                <td>{{ $item['qty'] }}</td>

                                <td>Rp {{ number_format($item['price']) }}</td>

                                <td>Rp {{ number_format($subtotal) }}</td>

                                <td>

                                    <form action="{{ route('cashier.remove', $item['id']) }}"
                                          method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">

                                            ❌

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center text-muted">

                                    Keranjang kosong

                                </td>

                            </tr>

                        @endforelse


                    </tbody>



                </table>


            </div>


        </div>



    </div>



    <!-- ================= RIGHT: PAYMENT ================= -->
    <div class="col-lg-4">


        <div class="card">


            <div class="card-header bg-white">

                <h5>
                    💰 Pembayaran
                </h5>

            </div>



            <div class="card-body">


                <h4 class="mb-3">

                    Total:
                    <b>Rp {{ number_format($total) }}</b>

                </h4>



                <form id="payForm">


                    <input type="number"
                           id="cash"
                           class="form-control mb-3"
                           placeholder="Uang pelanggan">


                    <button class="btn btn-primary w-100">

                        💵 Bayar

                    </button>


                </form>


            </div>


        </div>


    </div>


</div>



<!-- ================= SCRIPT ================= -->
<script>


/* BARCODE SCAN */
document.getElementById('barcode').addEventListener('keypress', function(e) {

    if (e.key === 'Enter') {

        e.preventDefault();

        let barcode = this.value;

        fetch(`/cashier/find-product?barcode=${barcode}`)
            .then(res => res.json())
            .then(data => {

                if (!data.success) {
                    alert('Produk tidak ditemukan');
                    return;
                }

                fetch("{{ route('cashier.add') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        product_id: data.product.id,
                        qty: 1
                    })
                }).then(() => location.reload());

            });

        this.value = '';

    }

});



/* PAYMENT */
document.getElementById('payForm').addEventListener('submit', function(e) {

    e.preventDefault();

    let cash = document.getElementById('cash').value;

    fetch("{{ route('cashier.pay') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: JSON.stringify({ cash: cash })
    })
    .then(res => res.json())
    .then(data => {

        if (data.success) {

            window.open(data.redirect, '_blank');
            location.reload();

        } else {
            alert(data.message);
        }

    });

});

</script>

@endsection