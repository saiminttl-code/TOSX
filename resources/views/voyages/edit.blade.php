@extends('layouts.app', ['title' => 'Ubah voyage'])
@section('content')
<div class="head"><h1>Ubah voyage {{ $voyage->vessel->name }} / {{ $voyage->voyage_no }}</h1></div>
<form method="POST" action="{{ route('voyages.update', $voyage) }}" class="panel f" style="max-width:900px">
  @csrf @method('PUT')
  @include('voyages._form')
  <div class="row end"><a class="btn" href="{{ route('voyages.index') }}">Batal</a><button class="btn pri">Simpan</button></div>
</form>
@endsection
