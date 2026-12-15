@extends('layouts.app', ['title' => 'Voyage'])
@section('content')
@php($can = auth()->user()->hasRole('planner'))
<div class="head">
  <div><h1>Voyage</h1><p class="sub">Jadwal kunjungan kapal.</p></div>
  <form class="row" method="GET">
    @foreach (['' => 'Semua'] + \App\Models\Voyage::STATUSES as $k => $l)
      <a class="btn sm {{ (string) $status === (string) $k ? 'pri' : '' }}" href="{{ route('voyages.index', $k ? ['status' => $k] : []) }}">{{ $l }}</a>
    @endforeach
  </form>
</div>
<div class="stack">
  @if ($can)
  <details class="panel add" @if ($errors->any()) open @endif>
    <summary class="btn pri">+ Voyage baru</summary>
    @if ($vessels->isEmpty())
      <p class="hint">Tambahkan kapal dulu di menu <a href="{{ route('vessels.index') }}">Kapal</a>.</p>
    @else
    <form method="POST" action="{{ route('voyages.store') }}" class="f">@csrf @include('voyages._form', ['voyage' => null])<div class="row end"><button class="btn pri">Simpan</button></div></form>
    @endif
  </details>
  @endif
  <section class="panel scroll">
    <table class="tbl"><thead><tr><th>Kapal</th><th>Voyage</th><th>Dermaga</th><th>ETA</th><th>ETD</th><th>ATA</th><th>ATD</th><th>Status</th><th class="num">Kontainer di yard</th><th></th></tr></thead><tbody>
    @forelse ($voyages as $v)
      <tr>
        <td><b>{{ $v->vessel->name }}</b></td><td class="mono">{{ $v->voyage_no }}</td><td>{{ $v->berth ?: '-' }}</td>
        <td class="num">{{ $v->eta?->format('d/m H:i') ?? '-' }}</td><td class="num">{{ $v->etd?->format('d/m H:i') ?? '-' }}</td>
        <td class="num">{{ $v->ata?->format('d/m H:i') ?? '-' }}</td><td class="num">{{ $v->atd?->format('d/m H:i') ?? '-' }}</td>
        <td><span class="tag {{ $v->status }}">{{ $v->statusLabel() }}</span></td>
        <td class="num"><a href="{{ route('containers.index', ['voyage_id' => $v->id]) }}">{{ $v->containers_count }}</a></td>
        <td>@if ($can)<a class="btn sm" href="{{ route('voyages.edit', $v) }}">Ubah</a>@endif</td>
      </tr>
    @empty
      <tr><td colspan="10" class="empty">Belum ada voyage.</td></tr>
    @endforelse
    </tbody></table>
    <div class="pager">{{ $voyages->links('partials.pager') }}</div>
  </section>
</div>
@endsection
