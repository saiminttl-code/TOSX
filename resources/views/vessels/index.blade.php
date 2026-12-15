@extends('layouts.app', ['title' => 'Kapal'])
@section('content')
@php($can = auth()->user()->hasRole('planner'))
<div class="head"><div><h1>Kapal</h1><p class="sub">Data induk kapal. Jadwal kedatangan diatur di menu Voyage.</p></div></div>
<div class="stack">
  @if ($can)
  <details class="panel add" @if ($vessels->isEmpty() || $errors->any()) open @endif>
    <summary class="btn pri">+ Kapal baru</summary>
    <form method="POST" action="{{ route('vessels.store') }}" class="f">@csrf @include('vessels._form', ['vessel' => null])<div class="row end"><button class="btn pri">Simpan</button></div></form>
  </details>
  @endif
  <section class="panel scroll">
    <table class="tbl"><thead><tr><th>Nama</th><th>Pelayaran</th><th>Call sign</th><th>IMO</th><th class="num">Voyage</th><th></th></tr></thead><tbody>
    @forelse ($vessels as $v)
      <tr><td><b>{{ $v->name }}</b></td><td>{{ $v->line ?: '-' }}</td><td>{{ $v->call_sign ?: '-' }}</td><td class="mono">{{ $v->imo ?: '-' }}</td><td class="num">{{ $v->voyages_count }}</td>
      <td>@if ($can)<a class="btn sm" href="{{ route('vessels.edit', $v) }}">Ubah</a>@endif</td></tr>
    @empty
      <tr><td colspan="6" class="empty">Belum ada kapal.</td></tr>
    @endforelse
    </tbody></table>
  </section>
</div>
@endsection
