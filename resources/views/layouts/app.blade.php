<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>KasirAPP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        background: #f3f4f6;
    }


    /* ===========================
   DESKTOP LAYOUT
=========================== */

    .wrapper {
        display: flex;
    }


    /* Sidebar kiri */
    .sidebar {
        width: 250px;
        height: 100vh;
        background: linear-gradient(180deg, #1e293b, #0f172a);
        color: white;
        position: fixed;
        top: 0;
        left: 0;
    }


    .logo {
        height: 70px;
        display: flex;
        justify-content: center;
        align-items: center;

        font-size: 24px;
        font-weight: bold;

        border-bottom: 1px solid #334155;
    }


    /* Profile */
    .profile {
        padding: 25px;
        text-align: center;
    }

    /* MENU SIDEBAR */
    .menu {
        margin-top: 20px;
    }

    .menu a {
        display: flex;
        align-items: center;
        gap: 12px;

        color: #cbd5e1;
        text-decoration: none;

        padding: 14px 25px;
        margin: 5px 12px;

        border-radius: 10px;
        transition: .3s;
    }


    .menu a:hover {
        background: #2563eb;
        color: white;
    }


    .menu a.active {
        background: #2563eb;
        color: white;
    }


    .menu i {
        width: 20px;
        font-size: 18px;
    }


    .profile-icon {
        width: 70px;
        height: 70px;

        margin: auto;

        border-radius: 50%;
        background: #2563eb;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 32px;
    }


    .profile h5 {
        margin-top: 15px;
    }


    .profile span {
        color: #94a3b8;
    }


    /* Content kanan */
    .content {
        margin-left: 250px;
        width: calc(100% - 250px);
        min-height: 100vh;
    }


    /* ===========================
   TOPBAR
=========================== */

    .topbar {
        height: 70px;

        background: white;

        padding: 0 25px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        box-shadow:
            0 2px 10px rgba(0, 0, 0, 0.08);
    }


    .top-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }


    /* Tombol hamburger default hidden */
    .mobile-menu-btn {
        display: none;

        border: none;
        background: transparent;

        font-size: 26px;
    }


    /* kanan */
    .top-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }


    .notification {
        width: 40px;
        height: 40px;

        border-radius: 50%;

        background: #e5e7eb;

        display: flex;
        justify-content: center;
        align-items: center;

        cursor: pointer;

        transition: .3s;
    }


    .notification:hover {
        background: #2563eb;
        color: white;
    }


    .logout-btn {
        border-radius: 10px;
    }


    /* halaman */
    .page-content {
        padding: 30px;
    }


    /* card global */
    .card {
        border: none;
        border-radius: 15px;

        box-shadow:
            0 5px 15px rgba(0, 0, 0, .08);

        transition: .3s;
    }


    .card:hover {
        transform: translateY(-5px);
    }


    /* ===========================
   MOBILE ONLY
   TIDAK mengubah desktop
=========================== */

    @media (max-width: 768px) {

        /* Sidebar desktop disembunyikan */
        .sidebar {
            display: none;
        }

        /* Content full */
        .content {
            margin-left: 0;
            width: 100%;
        }

        /* Tampilkan tombol hamburger */
        .mobile-menu-btn {
            display: block;
        }


        .topbar {
            padding: 0 15px;
        }


        .page-content {
            padding: 20px;
        }
    }
    </style>

</head>

<body>


    <div class="wrapper">


        <!-- SIDEBAR DESKTOP -->
        <div class="sidebar">


            <div class="logo">
                🛒 KasirAPP
            </div>


            <div class="profile">

                <div class="profile-icon">
                    <i class="bi bi-person-fill"></i>
                </div>


                <h5>
                    {{ auth()->user()->name }}
                </h5>


                <span>
                    {{ ucfirst(auth()->user()->role) }}
                </span>


            </div>


            @include('layouts.menu')


        </div>



        <!-- CONTENT -->
        <div class="content">


            <!-- TOPBAR -->
            <div class="topbar">


                <div class="top-left">


                    <!-- Tombol mobile -->
                    <button class="mobile-menu-btn" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar">

                        <i class="bi bi-list"></i>

                    </button>


                    <div>

                        <h5 class="mb-0">
                            Dashboard POS
                        </h5>


                        <small class="text-muted">
                            Sistem Manajemen Kasir Modern
                        </small>

                    </div>


                </div>



                <div class="top-right">


                    <!-- Notifikasi -->
                    <div class="notification">

                        <i class="bi bi-bell"></i>

                    </div>


                    <!-- Logout -->
                    <form action="{{ route('logout') }}" method="POST">


                        @csrf


                        <button class="btn btn-danger logout-btn">

                            <i class="bi bi-box-arrow-right"></i>
                            Logout

                        </button>


                    </form>


                </div>


            </div>


            <!-- Isi halaman -->
            <div class="page-content">


                @yield('content')


            </div>


        </div>


    </div>



    <!-- ==========================
     SIDEBAR MOBILE
========================== -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileSidebar">


        <div class="offcanvas-header">


            <h5 class="offcanvas-title">

                🛒 KasirAPP

            </h5>


            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas">

            </button>


        </div>


        <div class="offcanvas-body p-0">


            <!-- Pakai menu yang sama -->
            @include('layouts.menu')


        </div>


    </div>



    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>


</body>


</html>