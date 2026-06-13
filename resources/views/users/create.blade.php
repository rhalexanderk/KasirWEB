@extends('layouts.app')


@section('content')


<div class="row justify-content-center">


    <div class="col-lg-7">


        <div class="card">


            <div class="card-header bg-white">

                <h4 class="mb-0">

                    <i class="bi bi-person-plus-fill"></i>
                    Tambah User

                </h4>

            </div>


            <div class="card-body">


                <form method="POST"
                      action="{{ route('users.store') }}">


                    @csrf


                    <!-- Nama -->
                    <div class="mb-3">

                        <label class="form-label">

                            Nama User

                        </label>


                        <input 
                            type="text"
                            name="name"
                            class="form-control"
                            placeholder="Masukkan nama user"
                            required>


                    </div>



                    <!-- Email -->
                    <div class="mb-3">

                        <label class="form-label">

                            Email

                        </label>


                        <input 
                            type="email"
                            name="email"
                            class="form-control"
                            placeholder="Masukkan email"
                            required>


                    </div>



                    <!-- Password -->
                    <div class="mb-3">

                        <label class="form-label">

                            Password

                        </label>


                        <input 
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>


                    </div>



                    <!-- Role -->
                    <div class="mb-4">

                        <label class="form-label">

                            Role

                        </label>


                        <select 
                            name="role"
                            class="form-select">


                            <option value="admin">
                                Admin
                            </option>


                            <option value="cashier">
                                Kasir
                            </option>


                        </select>


                    </div>



                    <!-- Button -->
                    <div class="d-flex justify-content-between">


                        <a href="{{ route('users.index') }}"
                           class="btn btn-secondary">


                            <i class="bi bi-arrow-left"></i>
                            Kembali


                        </a>



                        <button class="btn btn-primary">


                            <i class="bi bi-save"></i>
                            Simpan User


                        </button>


                    </div>


                </form>


            </div>


        </div>


    </div>


</div>


@endsection