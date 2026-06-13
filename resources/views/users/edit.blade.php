@extends('layouts.app')


@section('content')


<div class="row justify-content-center">


    <div class="col-lg-7">


        <div class="card">


            <div class="card-header bg-white">


                <h4 class="mb-0">

                    <i class="bi bi-pencil-square"></i>
                    Edit User

                </h4>


            </div>



            <div class="card-body">


                <form method="POST"
                      action="{{ route('users.update', $user->id) }}">


                    @csrf
                    @method('PUT')


                    <!-- Nama -->
                    <div class="mb-3">


                        <label class="form-label">
                            Nama User
                        </label>


                        <input
                            type="text"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            class="form-control"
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
                            value="{{ old('email', $user->email) }}"
                            class="form-control"
                            required>


                    </div>


                    <!-- Password Baru -->
                    <div class="mb-3">


                        <label class="form-label">
                            Password Baru
                        </label>


                        <div class="input-group">


                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Kosongkan jika tidak ingin mengganti password">


                            <button
                                type="button"
                                class="btn btn-outline-secondary"
                                onclick="togglePassword('password')">


                                <i class="bi bi-eye"></i>


                            </button>


                        </div>


                        <small class="text-muted">
                            Password lama tetap digunakan jika field ini kosong.
                        </small>


                    </div>


                    <!-- Konfirmasi Password -->
                    <div class="mb-4">


                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>


                        <div class="input-group">


                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru">


                            <button
                                type="button"
                                class="btn btn-outline-secondary"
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
                            class="form-select">


                            <option
                                value="admin"
                                {{ $user->role == 'admin' ? 'selected' : '' }}>


                                Admin


                            </option>


                            <option
                                value="cashier"
                                {{ $user->role == 'cashier' ? 'selected' : '' }}>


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


                        <button class="btn btn-warning text-white">


                            <i class="bi bi-check-circle"></i>
                            Update User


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