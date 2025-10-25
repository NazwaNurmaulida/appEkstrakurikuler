{{-- <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html> --}}


<!DOCTYPE html>
<html>
<head>
    <title>Data Ekskul - MI Asaasul Islam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    {{-- <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold" href="{{ route('ekskul.index') }}">
                Sistem Ekskul
            </a>

            @auth
            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    Halo, {{ Auth::user()->name }}
                    @if(Auth::user()->hasRole('admin'))
                        <span class="badge bg-light text-dark ms-1">Admin</span>
                    @endif
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </nav> --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
            Sistem Ekskul
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            @auth
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                {{-- 🔹 Menu Umum untuk semua role --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       href="{{ route('dashboard') }}">
                       Dashboard
                    </a>
                </li>

                {{-- 🔹 Menu khusus ADMIN --}}
                @role('admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}"
                           href="{{ route('siswa.index') }}">
                           Data Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ekskul.*') ? 'active' : '' }}"
                           href="{{ route('ekskul.index') }}">
                           Ekstrakurikuler
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pembimbing.*') ? 'active' : '' }}"
                           href="{{ route('pembimbing.index') }}">
                           Pembimbing
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pendaftaran.*') ? 'active' : '' }}"
                           href="{{ route('pendaftaran.index') }}">
                           Pendaftaran Ekskul
                        </a>
                    </li>
                @endrole
                @role('admin|siswa|pembimbing')
                <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}"
                           href="{{ route('jadwal.index') }}">
                           Jadwal Ekskul
                        </a>
                    </li>
                @endrole
                {{-- 🔹 Menu ADMIN dan PEMBIMBING --}}
                @role('pembimbing|siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}"
                           href="{{ route('nilai.index') }}">
                           Nilai Ekskul
                        </a>
                    </li>
                @endrole
                @role('pembimbing')
                     <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('absensi.*') ? 'active' : '' }}"
                           href="{{ route('absensi.index') }}">
                           Absensi
                        </a>
                    </li>
                @endrole

                {{-- @role('siswa')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nilai.*') ? 'active' : '' }}"
                           href="{{ route('nilai.index') }}">
                           Nilai Ekskul
                        </a>
                    </li>
                @endrole --}}
            </ul>

            {{-- 🔹 Bagian kanan: Profil dan Logout --}}
            <ul class="navbar-nav ms-auto">
                {{-- <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white" href="#" id="userDropdown"
                       role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ Auth::user()->name }}
                        @if(Auth::user()->hasRole('admin'))
                            <span class="badge bg-light text-dark ms-1">Admin</span>
                        @elseif(Auth::user()->hasRole('pembimbing'))
                            <span class="badge bg-warning text-dark ms-1">Pembimbing</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">Profil</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li> --}}

            <div class="d-flex align-items-center gap-3">
                <span class="text-white">
                    Halo, {{ Auth::user()->name }}
                    @if(Auth::user()->hasRole('admin'))
                        <span class="badge bg-light text-dark ms-1">Admin</span>
                    @endif
                </span>

                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        Logout
                    </button>
                </form>
            </div>

            </ul>
            @endauth
        </div>
    </div>
</nav>

    <main>
        @yield('content')
    </main>
</body>
</html>

