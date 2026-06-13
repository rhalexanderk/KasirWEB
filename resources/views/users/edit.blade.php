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
                            value="{{ $user->name }}"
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
                            value="{{ $user->email }}"
                            class="form-control"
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


@endsection