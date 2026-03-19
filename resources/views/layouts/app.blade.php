<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventBook') – EventBook</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --brand: #2563eb;
            --brand-dark: #1d4ed8;
        }
        body { font-family: 'Inter', sans-serif; background: #f1f5f9; }
        .navbar { box-shadow: 0 1px 3px rgba(0,0,0,.15); }
        .navbar-brand { font-weight: 700; font-size: 1.2rem; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.07); border-radius: .75rem; }
        .card-header { border-radius: .75rem .75rem 0 0 !important; }
        .btn-primary { background: var(--brand); border-color: var(--brand); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); }
        .badge-booked { background: #16a34a !important; }
        .badge-cancelled { background: #dc2626 !important; }
        .seat-badge { font-size: .78rem; font-weight: 600; padding: .3rem .6rem; border-radius: 99px; }
        .event-card:hover { transform: translateY(-2px); transition: transform .2s; }
        .page-header { padding: 1.5rem 0 1rem; }
        footer { margin-top: 4rem; padding: 1.5rem 0; border-top: 1px solid #e2e8f0; color: #94a3b8; font-size: .85rem; }
    </style>
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('events.index') }}">
            <i class="bi bi-calendar-event-fill text-primary me-1"></i> EventBook
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('events.index') ? 'active' : '' }}"
                       href="{{ route('events.index') }}">
                        <i class="bi bi-calendar3"></i> Events
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('events.create') ? 'active' : '' }}"
                       href="{{ route('events.create') }}">
                        <i class="bi bi-plus-circle"></i> Create Event
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('bookings.*') ? 'active' : '' }}"
                       href="{{ route('bookings.index') }}">
                        <i class="bi bi-ticket-perforated"></i> My Bookings
                    </a>
                </li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#"
                       data-bs-toggle="dropdown">
                        <span class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center"
                              style="width:30px;height:30px;font-size:.8rem;font-weight:700;color:#fff;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        {{ auth()->user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">{{ auth()->user()->email }}</h6></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('bookings.index') }}">
                                <i class="bi bi-ticket-perforated me-2"></i>My Bookings
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}"
                       href="{{ route('login') }}">Login</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary btn-sm ms-1 my-1"
                       href="{{ route('register') }}">Register</a>
                </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container my-4">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>{{ session('error') }}</div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @yield('content')
</main>

<footer>
    <div class="container text-center">
        &copy; {{ date('Y') }} EventBook. Built with Laravel 11.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
