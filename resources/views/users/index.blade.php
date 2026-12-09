@extends('layouts.app', ['title' => 'Pengguna'])
@section('content')
<div class="head"><div><h1>Pengguna</h1><p class="sub">Admin: semua menu · Perencana: kapal, voyage, block yard · Petugas Gate: gate in/out · Operator Yard: penempatan yard. Semua peran bisa melihat dasbor, yard, dan pencarian kontainer.</p></div></div>
<div class="stack">
  <details class="panel add">
    <summary class="btn pri">+ Pengguna baru</summary>
    <form method="POST" action="{{ route('users.store') }}" class="f">
      @csrf
      <div class="grid4">
        <label>Nama<input name="name" maxlength="100" required value="{{ old('name') }}"></label>
        <label>Email<input type="email" name="email" required value="{{ old('email') }}"></label>
        <label>Peran<select name="role">@foreach (\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected(old('role', 'gate') === $k)>{{ $l }}</option>@endforeach</select></label>
        <label>Kata sandi (min. 8)<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
      </div>
      <div class="row end"><button class="btn pri">Buat pengguna</button></div>
    </form>
  </details>
  @foreach ($users as $user)<form method="POST" action="{{ route('users.update', $user) }}" id="u{{ $user->id }}" hidden>@csrf @method('PUT')</form>@endforeach
  <section class="panel scroll">
    <table class="tbl"><thead><tr><th>Nama</th><th>Email</th><th>Peran</th><th>Aktif</th><th>Kata sandi baru</th><th></th></tr></thead><tbody>
    @foreach ($users as $user)
      <tr>
        <td><b>{{ $user->name }}</b></td>
        <td>{{ $user->email }}</td>
        <td><select name="role" form="u{{ $user->id }}" class="btn sm">@foreach (\App\Models\User::ROLES as $k => $l)<option value="{{ $k }}" @selected($user->role === $k)>{{ $l }}</option>@endforeach</select></td>
        <td><input type="hidden" name="active" value="0" form="u{{ $user->id }}"><input type="checkbox" name="active" value="1" form="u{{ $user->id }}" @checked($user->active) aria-label="Aktif"></td>
        <td><input type="password" name="password" form="u{{ $user->id }}" minlength="8" placeholder="biarkan kosong" autocomplete="new-password" class="btn sm" style="width:160px"></td>
        <td><button class="btn sm" form="u{{ $user->id }}">Simpan</button></td>
      </tr>
    @endforeach
    </tbody></table>
  </section>
</div>
@endsection
