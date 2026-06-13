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
                            value="{{ old('name') }}"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Masukkan nama user"
                            required>


                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror


                    </div>


                    <!-- Email -->
                    <div class="mb-3">


                        <label class="form-label">
                            Email
                        </label>


                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Masukkan email"
                            required>


                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror


                    </div>


                    <!-- Password -->
                    <div class="mb-3">


                        <label class="form-label">
                            Password
                        </label>


                        <div class="input-group">


                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan password"
                                required>


                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password')">


                                <i class="bi bi-eye"></i>


                            </button>


                        </div>


                        @error('password')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror


                    </div>


                    <!-- Konfirmasi Password -->
                    <div class="mb-3">


                        <label class="form-label">
                            Konfirmasi Password
                        </label>


                        <div class="input-group">


                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password"
                                required>


                            <button
                                class="btn btn-outline-secondary"
                                type="button"
                                onclick="togglePassword('password_confirmation')">


                                <i class="bi bi-eye"></i>


                            </button>


                        </div>


                    </div>


                    <!-- Role -->
                    <div class="mb-4">


                        <label class="form-label">
                            Role
                        </label>


                        <select
                            name="role"
                            class="form-select @error('role') is-invalid @enderror">


                            <option value="admin"
                                {{ old('role') == 'admin' ? 'selected' : '' }}>

                                Admin

                            </option>


                            <option value="cashier"
                                {{ old('role') == 'cashier' ? 'selected' : '' }}>

                                Kasir

                            </option>


                        </select>


                        @error('role')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror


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


<script>


function togglePassword(id)
{
    let input = document.getElementById(id);


    if (input.type === "password")
    {
        input.type = "text";
    }
    else
    {
        input.type = "password";
    }
}


</script>


@endsection