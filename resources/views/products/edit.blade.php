@extends('layouts.app')


@section('content')


<div class="row justify-content-center">


    <div class="col-lg-7">


        <div class="card">


            <div class="card-header bg-white">


                <h4 class="mb-0">

                    <i class="bi bi-pencil-square"></i>
                    Edit Produk

                </h4>


            </div>



            <div class="card-body">


                <form action="{{ route('products.update', $product->id) }}"
                      method="POST">


                    @csrf
                    @method('PUT')


                    <div class="mb-3">

                        <label class="form-label">
                            Barcode
                        </label>


                        <input type="text"
                               name="barcode"
                               value="{{ $product->barcode }}"
                               class="form-control">


                    </div>



                    <div class="mb-3">


                        <label class="form-label">
                            Nama Produk
                        </label>


                        <input type="text"
                               name="name"
                               value="{{ $product->name }}"
                               class="form-control">


                    </div>



                    <div class="mb-3">


                        <label class="form-label">
                            Harga
                        </label>


                        <input type="number"
                               name="price"
                               value="{{ $product->price }}"
                               class="form-control">


                    </div>



                    <div class="mb-4">


                        <label class="form-label">
                            Stok
                        </label>


                        <input type="number"
                               name="stock"
                               value="{{ $product->stock }}"
                               class="form-control">


                    </div>



                    <div class="d-flex justify-content-between">


                        <a href="{{ route('products.index') }}"
                           class="btn btn-secondary">


                            <i class="bi bi-arrow-left"></i>
                            Kembali


                        </a>



                        <button class="btn btn-warning text-white">


                            <i class="bi bi-check-circle"></i>
                            Update Produk


                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


@endsection