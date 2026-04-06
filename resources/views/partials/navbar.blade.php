<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Voting System</a>
        
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active text-primary fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active text-primary fw-bold' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('candidates.*') ? 'active text-primary fw-bold' : '' }}" href="{{ route('candidates.index') }}">
                        {{ auth()->user()->role === 'admin' ? 'Manage Candidates' : 'Vote Now' }}
                    </a>
                </li>
                @endauth
            </ul>
            
            <div class="d-flex align-items-center text-white gap-3">
                @auth
                    <span>Welcome, {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm fw-bold">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm fw-bold">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>