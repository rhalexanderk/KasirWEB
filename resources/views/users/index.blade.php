@extends('layouts.app')


@section('content')


<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h2 class="fw-bold mb-1">
            User Management
        </h2>

        <p class="text-muted">
            Kelola semua akun pengguna KasirAPP
        </p>

    </div>


    <a href="{{ route('users.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-circle"></i>
        Tambah User

    </a>

</div>



<!-- TABLE USER -->
<div class="card">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">

                    <tr>

                        <th width="60">
                            No
                        </th>

                        <th>
                            Nama
                        </th>

                        <th>
                            Email
                        </th>

                        <th width="120">
                            Role
                        </th>

                        <th width="160">
                            Aksi
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($users as $index => $user)

                    <tr>

                        <td>
                            {{ $index + 1 }}
                        </td>


                        <td>

                            <b>
                                {{ $user->name }}
                            </b>

                        </td>


                        <td>
                            {{ $user->email }}
                        </td>


                        <td>

                            @if($user->role == 'admin')

                                <span class="badge bg-danger">
                                    Admin
                                </span>

                            @else

                                <span class="badge bg-primary">
                                    Kasir
                                </span>

                            @endif


                        </td>


                        <td>


                            <a href="{{ route('users.edit', $user->id) }}"
                               class="btn btn-warning btn-sm">

                                <i class="bi bi-pencil-square"></i>

                            </a>


                            <form action="{{ route('users.destroy', $user->id) }}"
                                  method="POST"
                                  class="d-inline">

                                @csrf

                                @method('DELETE')


                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus user ini?')">

                                    <i class="bi bi-trash"></i>

                                </button>


                            </form>


                        </td>


                    </tr>


                    @empty


                    <tr>

                        <td colspan="5"
                            class="text-center text-muted">

                            Belum ada data user

                        </td>

                    </tr>


                    @endforelse


                </tbody>


            </table>


        </div>


    </div>


</div>


@endsection