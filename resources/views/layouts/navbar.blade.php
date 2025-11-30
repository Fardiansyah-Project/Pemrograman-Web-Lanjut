<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Admin Produk</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav ms-auto">
                <a class="nav-link {{ request()->is('products') ? 'active' : '' }}" aria-current="page" href="{{ url('/products') }}">Produk</a>
                <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" aria-current="page" href="#">Laporan</a>
            </div>
        </div>
    </div>
</nav>
