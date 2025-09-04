<header class="w-100">
    <div class="bg-dark text-white text-end px-3 py-1 px-sm-4"
         style="font-family: 'Swiss 721', serif; font-size: 0.75rem; font-weight: 400;">
        <div class="d-inline-flex gap-2 gap-sm-3 align-items-center">
            <div class="dropdown d-inline">
                <button class="btn btn-sm btn-dark d-flex align-items-center gap-1"
                        type="button"
                        id="currencyDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="font-family: 'Swiss 721', serif; font-size: 0.75rem; font-weight: 400;">
                    <span class="d-none d-sm-inline">Netherlands</span> (EUR €)
                    <img src="{{ asset('images/dropdown-arrow.png') }}" alt="arrow" style="width:10px; height:6px;">
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="currencyDropdown">
                    <li><a class="dropdown-item" href="#">Germany (EUR €)</a></li>
                    <li><a class="dropdown-item" href="#">USA (USD $)</a></li>
                    <li><a class="dropdown-item" href="#">UK (GBP £)</a></li>
                </ul>
            </div>

            <div class="dropdown d-inline">
                <button class="btn btn-sm btn-dark d-flex align-items-center gap-1"
                        type="button"
                        id="languageDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                        style="font-family: 'Swiss 721', serif; font-size: 0.75rem; font-weight: 400;">
                    English
                    <img src="{{ asset('images/dropdown-arrow.png') }}" alt="arrow" style="width:10px; height:6px;">
                </button>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="languageDropdown">
                    <li><a class="dropdown-item" href="#">English</a></li>
                    <li><a class="dropdown-item" href="#">Deutsch</a></li>
                    <li><a class="dropdown-item" href="#">Français</a></li>
                </ul>
            </div>
        </div>
    </div>

  @php
    $name = auth()->user()->name ?? '';
    $initials = collect(explode(' ', $name))->map(fn($part) => strtoupper(substr($part, 0, 1)))->join('');
@endphp

<nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm px-4">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold text-danger fst-italic" href="#">
            RICONA
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav d-flex justify-content-center w-100 mb-2 mb-md-0">
                <li class="nav-item"><a class="nav-link" href="#">Men</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Women</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Kids</a></li>
                <li class="nav-item"><a class="nav-link" href="#">Accessories</a></li>
            </ul>

            <div id="navIcons" class="d-flex gap-3 align-items-center ms-md-auto mt-2 mt-md-0">
                @auth
                    <div class="dropdown">
                        <a class="text-dark d-flex align-items-center" href="#" role="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="rounded-circle d-flex justify-content-center align-items-center" style="width:35px; height:35px; background-color:#d4d4d4; color:#333; font-weight:600; font-size:14px;">
                                {{ $initials }}
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-dark fs-5"><i class="bi bi-person"></i></a>
                @endauth

                <button class="btn p-0 border-0 text-dark fs-5" id="openFullscreenSearch">
                    <i class="bi bi-search"></i>
                </button>
                <button class="btn p-0 border-0 text-dark fs-5" id="openCartOverlay">
                    <i class="bi bi-cart"></i>
                </button>
            </div>
        </div>
    </div>
</nav>
        <div id="fullscreenSearchOverlay" class="search-overlay">
            <button class="close-overlay-btn" id="closeFullscreenSearch">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="search-overlay-content">
                <form class="d-flex justify-content-center">
                    <div class="input-group search-input-group">
                        <input type="text" class="form-control search-overlay-input" placeholder="Search our store" aria-label="Search">
                        <button class="btn btn-outline-secondary search-overlay-btn" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div id="cartOverlay" class="cart-overlay">
            <button class="close-overlay-btn" id="closeCartOverlay">
                <i class="bi bi-x-lg"></i>
            </button>
            <div class="cart-overlay-content">
                <div class="text-center">
                    <p class="fs-1 text-secondary mb-3"><i class="bi bi-bag"></i></p>
                    <h3 class="fw-bold">Your cart is empty</h3>
                    <button class="btn btn-dark mt-4">START SHOPPING</button>
                </div>
            </div>
        </div>
</header>

