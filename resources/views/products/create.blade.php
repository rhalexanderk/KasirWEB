@extends('layouts.app')


@section('content')


<div class="row justify-content-center">


    <div class="col-lg-7">


        <div class="card">


            <div class="card-header bg-white">


                <h4 class="mb-0">

                    <i class="bi bi-box-seam"></i>
                    Tambah Produk

                </h4>


            </div>


            <div class="card-body">


                <form action="{{ route('products.store') }}"
                      method="POST">


                    @csrf


                    <div class="mb-3">

                        <label class="form-label">
                            Barcode
                        </label>

                        <input type="text"
                               name="barcode"
                               class="form-control"
                               required>

                    </div>



                    <div class="mb-3">

                        <label class="form-label">
                            Nama Produk
                        </label>


                        <input type="text"
                               name="name"
                               class="form-control"
                               required>

                    </div>



                    <div class="mb-3">

                        <label class="form-label">
                            Harga
                        </label>


                        <input type="number"
                               name="price"
                               class="form-control"
                               required>

                    </div>



                    <div class="mb-4">

                        <label class="form-label">
                            Stok
                        </label>


                        <input type="number"
                               name="stock"
                               class="form-control"
                               required>

                    </div>


                    <div class="d-flex justify-content-between">


                        <a href="{{ route('products.index') }}"
                           class="btn btn-secondary">


                            <i class="bi bi-arrow-left"></i>
                            Kembali


                        </a>



                        <button class="btn btn-primary">


                            <i class="bi bi-save"></i>
                            Simpan Produk


                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


@endsection