<div class="menu">

    <!-- Dashboard -->
    <a href="/"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">

        <i class="bi bi-house-fill"></i>
        Dashboard

    </a>


    <!-- Kasir -->
    <a href="/cashier"
       class="{{ request()->is('cashier*') ? 'active' : '' }}">

        <i class="bi bi-cart-fill"></i>
        Kasir

    </a>


    <!-- Menu khusus admin -->
    @if(auth()->user()->role == 'admin')

        <a href="/products"
           class="{{ request()->is('products*') ? 'active' : '' }}">

            <i class="bi bi-box-seam"></i>
            Produk

        </a>


        <a href="/users"
           class="{{ request()->is('users*') ? 'active' : '' }}">

            <i class="bi bi-people-fill"></i>
            User Management

        </a>

    @endif

</div>