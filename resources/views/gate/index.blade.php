@extends('layouts.app', ['title' => 'Transaksi Gate'])
@section('content')
<div class="head">
  <div><h1>Transaksi Gate</h1><p class="sub">{{ $events->where('type', 'gate_in')->count() }} gate in · {{ $events->where('type', 'gate_out')->count() }} gate out</p></div>
  <form class="row" method="GET"><input type="date" name="tanggal" value="{{ $date->toDateString() }}" class="btn" onchange="this.form.submit()"><a class="btn pri" href="{{ route('gate.in') }}">+ Gate In</a><a class="btn" href="{{ route('gate.out') }}">Gate Out</a></form>
</div>
<section class="panel scroll">
  <table class="tbl"><thead><tr><th>Jam</th><th>Jenis</th><th>Kontainer</th><th>Ukuran</th><th>F/E</th><th>Truk</th><th>Sopir</th><th>Segel</th><th>Petugas</th></tr></thead><tbody>
  @forelse ($events as $e)
    <tr>
      <td class="num">{{ $e->occurred_at->format('H:i') }}</td>
      <td><span class="tag {{ $e->type }}">{{ $e->typeLabel() }}</span></td>
      <td class="mono"><a href="{{ route('containers.show', $e->container->number) }}">{{ $e->container->number }}</a></td>
      <td>{{ $e->container->size }}' {{ $e->container->type }}</td>
      <td>{{ $e->container->full_empty }}</td>
      <td>{{ $e->truck_no }}</td>
      <td>{{ $e->driver_name ?: '-' }}</td>
      <td>{{ $e->seal_no ?: '-' }}</td>
      <td>{{ $e->user?->name ?? '-' }}</td>
    </tr>
  @empty
    <tr><td colspan="9" class="empty">Belum ada transaksi gate pada tanggal ini.</td></tr>
  @endforelse
  </tbody></table>
</section>
@endsection
