@extends('layouts.app')


@section('content')

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            Product Management
        </h2>

        <p class="text-muted mb-0">
            Kelola data produk KasirAPP
        </p>

    </div>


    <a href="{{ route('products.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>
        Tambah Produk

    </a>

</div>


<!-- TABLE -->
<div class="card">

    <div class="card-body">


        <div class="table-responsive">


            <table class="table table-hover align-middle">


                <thead class="table-light">


                    <tr>

                        <th>No</th>

                        <th>Barcode</th>

                        <th>Nama Produk</th>

                        <th>Harga</th>

                        <th>Stok</th>

                        <th width="150">
                            Aksi
                        </th>


                    </tr>


                </thead>


                <tbody>


                    @forelse($products as $index => $product)


                    <tr>


                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            <span class="badge bg-dark">
                                {{ $product->barcode }}
                            </span>

                        </td>


                        <td>

                            <b>
                                {{ $product->name }}
                            </b>

                        </td>


                        <td>

                            Rp {{ number_format($product->price, 0, ',', '.') }}

                        </td>


                        <td>


                            @if($product->stock <= 5)

                                <span class="badge bg-danger">
                                    {{ $product->stock }}
                                </span>


                            @elseif($product->stock <= 20)


                                <span class="badge bg-warning text-dark">
                                    {{ $product->stock }}
                                </span>


                            @else


                                <span class="badge bg-success">
                                    {{ $product->stock }}
                                </span>


                            @endif


                        </td>


                        <td>


                            <a href="{{ route('products.edit', $product->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>


                            <form action="{{ route('products.destroy', $product->id) }}"
                                  method="POST"
                                  class="d-inline">


                                @csrf

                                @method('DELETE')


                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus produk ini?')">


                                    <i class="bi bi-trash"></i>


                                </button>


                            </form>


                        </td>


                    </tr>


                    @empty


                    <tr>


                        <td colspan="6"
                            class="text-center text-muted">


                            Belum ada produk


                        </td>


                    </tr>


                    @endforelse


                </tbody>


            </table>


        </div>


    </div>

</div>


@endsection