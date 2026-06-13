@extends('layouts.app')

@section('content')


<div class="row g-4">


    <!-- PENJUALAN -->
    <div class="col-lg-3">

        <div class="card">

            <div class="card-body">

                <h6>💰 Total Penjualan</h6>

                <h3>
                    Rp {{ number_format($totalPenjualan) }}
                </h3>

                <small class="text-success">
                    Hari ini
                </small>

            </div>

        </div>

    </div>



    <!-- TRANSAKSI -->
    <div class="col-lg-3">

        <div class="card">

            <div class="card-body">

                <h6>🧾 Transaksi</h6>

                <h3>{{ $totalTransaksi }}</h3>

                <small>Hari ini</small>

            </div>

        </div>

    </div>



    <!-- PRODUK -->
    <div class="col-lg-3">

        <div class="card">

            <div class="card-body">

                <h6>📦 Produk</h6>

                <h3>{{ $totalProduk }}</h3>

                <small>Total item</small>

            </div>

        </div>

    </div>



    <!-- USER -->
    <div class="col-lg-3">

        <div class="card">

            <div class="card-body">

                <h6>👥 User</h6>

                <h3>{{ $totalUser }}</h3>

                <small>Akun terdaftar</small>

            </div>

        </div>

    </div>


</div>



<!-- ACTIVITY -->
<div class="row mt-4">


    <div class="col-lg-8">

        <div class="card">

            <div class="card-header bg-white">

                <b>Aktivitas Terakhir</b>

            </div>


            <div class="card-body">


                <table class="table">


                    <thead>

                        <tr>

                            <th>Waktu</th>
                            <th>Transaksi</th>
                            <th>Total</th>

                        </tr>

                    </thead>



                    <tbody>


                        @forelse($latestTransaction as $trx)

                            <tr>

                                <td>
                                    {{ $trx->created_at }}
                                </td>

                                <td>
                                    #{{ $trx->id }}
                                </td>

                                <td>
                                    Rp {{ number_format($trx->total) }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center">
                                    Belum ada transaksi
                                </td>

                            </tr>

                        @endforelse


                    </tbody>


                </table>


            </div>

        </div>

    </div>



    <!-- USER INFO -->
    <div class="col-lg-4">

        <div class="card">

            <div class="card-body">

                <h6>👤 User Login</h6>

                <p>
                    Nama: {{ auth()->user()->name }}
                </p>

                <p>
                    Role: {{ auth()->user()->role }}
                </p>

                <span class="badge bg-success">
                    Online
                </span>

            </div>

        </div>

    </div>


</div>


@endsection