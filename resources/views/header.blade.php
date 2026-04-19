<header id="header">
    <!-- Header Top -->
    <div class="header_top">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <div class="contactinfo">
                        <ul class="nav nav-pills">
                            <li><a href="#"><i class="fa fa-phone"></i> +261 45 102 68</a></li>
                            <li><a href="#"><i class="fa fa-envelope"></i> shop@contact.com</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="social-icons pull-right">
                        <ul class="nav navbar-nav">
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Middle -->
    <div class="header-middle">
        <div class="container">
            <div class="row">
                <div class="col-sm-4">
                    <div class="logo pull-left">
                        <a href="{{ route('front') }}">
                            <img src="{{ asset('images/home/Shopping-free-.png') }}" alt="Logo" class="img-fluid logo-img" />
                        </a>
                    </div>
                    <style>
                        .logo-img {
                            max-width: 50px;
                            height: auto;
                        }
                    </style>

                    <div class="btn-group pull-right">
                        <div class="btn-group">
                            <button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
                                USA <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="#">Canada</a></li>
                                <li><a href="#">UK</a></li>
                            </ul>
                        </div>

                        <div class="btn-group">
                            <button type="button" class="btn btn-default dropdown-toggle usa" data-toggle="dropdown">
                                DEVISES <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu" id="devise-dropdown">

                                    <li>
                                        <a href="#" class="devise-item" data-id="">Ariary</a>
                                    </li>

                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-sm-8">
                    <div class="shop-menu pull-right">
                        <ul class="nav navbar-nav">
                            @auth
                                <li class="dropdown">
                                    <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                        <div class="account-circle">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                                        <span class="caret"></span>
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li>
                                            @if (Auth::check() && Auth::user()->role->role === 'Administrateur')
                                                <a href="{{ route('dashboard') }}">
                                                    <i class="fa fa-user"></i> Dashboard
                                                </a>
                                            @else
                                                <a href="{{ route('profile.show', Auth::user()->id) }}">
                                                    <i class="fa fa-user"></i> Profile
                                                </a>
                                            @endif
                                        </li>

                                        <li><a href="#"><i class="fa fa-cog"></i> Settings</a></li>
                                        <li>
                                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                <i class="fa fa-sign-out"></i> Logout
                                            </a>
                                        </li>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </ul>
                                </li>
                            @else
                                <li><a href="{{ route('login') }}"><i class="fa fa-lock"></i> Login</a></li>
                            @endauth
                            <li><a href="#"><i class="fa fa-star"></i> Wishlist</a></li>
                            <li>
                                @if (Auth::check() && !Route::is('cart.show') && !Route::is('profile.show')) <!-- Vérification si l'utilisateur est connecté, qu'il n'est pas sur la page du panier, et qu'il n'est pas sur la page de profil -->
                                    <a href="{{ route('cart.show') }}">
                                        <i class="fa fa-shopping-cart"></i>
                                        (<span id="cart-count">{{ session()->has('cart') ? array_sum(session('cart')) : 0 }}</span>) <!-- Affiche la quantité d'articles dans le panier -->
                                    </a>
                                @elseif (!Auth::check() && !Route::is('cart.show') && !Route::is('profile.show')) <!-- Si l'utilisateur n'est pas connecté, qu'il n'est pas sur la page panier, et qu'il n'est pas sur la page de profil -->
                                    <a href="#" id="cart-alert">
                                        <i class="fa fa-shopping-cart"></i>
                                        (0) <!-- Affiche "0" si l'utilisateur n'est pas connecté -->
                                    </a>
                                @endif
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Header Bottom -->
    <div class="header-bottom">
        <div class="container">
            <div class="row">
                <div class="col-sm-9">
                    <div class="navbar-header">
                        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                            <span class="sr-only">Toggle navigation</span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                    </div>
                    <div class="mainmenu pull-left">
                        <ul class="nav navbar-nav collapse navbar-collapse">
                            <li class="{{ Request::is('/') ? 'active' : '' }}">
                                <a href="{{ route('front') }}">Accueil</a>
                            </li>
                            <li class="{{ Request::is('products') ? 'active' : '' }}">
                                <a href="{{ route('all.products') }}">Produits</a>
                            </li>
                            <li class="{{ Request::is('contact') ? 'active' : '' }}">
                                <a href="#">Contact</a>
                            </li>
                        </ul>

                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="search_box pull-right">
                        <input type="text" placeholder="Search" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.getElementById('cart-alert').addEventListener('click', function(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Non connecté',
        text: 'Veuillez vous connecter pour voir votre panier.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Se connecter',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '{{ route("login") }}';
        }
    });
});
</script>

