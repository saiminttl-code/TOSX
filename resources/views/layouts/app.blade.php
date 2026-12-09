<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ isset($title) ? $title.' · ' : '' }}TOSX</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
@php($u = auth()->user())
<div class="top"><div class="in">
  <a class="brand" href="{{ route('dashboard') }}">TOS<span>X</span></a>
  <nav class="nav" aria-label="Menu utama">
    <a href="{{ route('dashboard') }}" @class(['on' => request()->routeIs('dashboard')])>Dasbor</a>
    @if ($u->hasRole('gate'))
    <a href="{{ route('gate.in') }}" @class(['on' => request()->routeIs('gate.in')])>Gate In</a>
    <a href="{{ route('gate.out') }}" @class(['on' => request()->routeIs('gate.out')])>Gate Out</a>
    <a href="{{ route('gate.index') }}" @class(['on' => request()->routeIs('gate.index')])>Transaksi Gate</a>
    @endif
    <a href="{{ route('yard.index') }}" @class(['on' => request()->routeIs('yard.*')])>Yard</a>
    <a href="{{ route('containers.index') }}" @class(['on' => request()->routeIs('containers.*')])>Kontainer</a>
    <a href="{{ route('voyages.index') }}" @class(['on' => request()->routeIs('voyages.*')])>Voyage</a>
    <a href="{{ route('vessels.index') }}" @class(['on' => request()->routeIs('vessels.*')])>Kapal</a>
    @if ($u->hasRole('admin'))
    <a href="{{ route('users.index') }}" @class(['on' => request()->routeIs('users.*')])>Pengguna</a>
    @endif
  </nav>
  <form class="quick" action="{{ route('containers.index') }}" role="search">
    <input name="q" placeholder="Cari kontainer" aria-label="Cari nomor kontainer" autocomplete="off">
  </form>
  <div class="me">
    <span>{{ $u->name }} · {{ $u->roleLabel() }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button>Keluar</button></form>
  </div>
</div></div>
@endauth
<main class="wrap">
@if ($errors->any())
<div class="errs" role="alert" style="margin-bottom:16px"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif
@yield('content')
</main>
@if (session('status'))
<div class="toast" role="status">{{ session('status') }}</div>
@endif
<script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
