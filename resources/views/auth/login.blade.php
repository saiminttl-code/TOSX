@extends('layouts.app', ['title' => 'Masuk'])
@section('content')
<div class="auth">
  <span class="brand">TOS<span>X</span></span>
  <p class="sub" style="margin-bottom:20px">Terminal Operating System Petikemas</p>
  <form method="POST" action="{{ route('login') }}" class="panel f">
    @csrf
    <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
    <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
    <label class="chk"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    <button class="btn pri big">Masuk</button>
  </form>
  <p class="hint" style="margin-top:12px">Akun dibuat oleh admin. Hubungi admin bila belum punya akun.</p>
</div>
@endsection
