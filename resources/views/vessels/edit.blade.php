@extends('layouts.app', ['title' => 'Ubah kapal'])
@section('content')
<div class="head"><h1>Ubah kapal</h1></div>
<form method="POST" action="{{ route('vessels.update', $vessel) }}" class="panel f" style="max-width:720px">
  @csrf @method('PUT')
  @include('vessels._form')
  <div class="row end"><a class="btn" href="{{ route('vessels.index') }}">Batal</a><button class="btn pri">Simpan</button></div>
</form>
@endsection
