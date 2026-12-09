@extends('layouts.app', ['title' => 'Dasbor'])
@section('content')
<div class="head">
  <div><h1>Dasbor</h1><p class="sub">{{ now()->translatedFormat('l, d F Y H:i') }}</p></div>
  @if (auth()->user()->hasRole('gate'))
  <div class="row"><a class="btn pri" href="{{ route('gate.in') }}">+ Gate In</a><a class="btn" href="{{ route('gate.out') }}">Gate Out</a></div>
  @endif
</div>
<div class="stack">
  <div class="stats">
    <div class="stat"><b>{{ $stats['in_yard'] }}</b><span>Kontainer di yard</span></div>
    <div class="stat"><b>{{ $stats['gate_in_today'] }}</b><span>Gate in hari ini</span></div>
    <div class="stat"><b>{{ $stats['gate_out_today'] }}</b><span>Gate out hari ini</span></div>
    <a class="stat {{ $stats['unplaced'] ? 'warn' : '' }}" href="{{ route('yard.index') }}" style="text-decoration:none;color:inherit"><b>{{ $stats['unplaced'] }}</b><span>Menunggu penempatan yard</span></a>
  </div>
  <div class="cols wide">
    <section class="panel">
      <h2>Okupansi yard</h2>
      @forelse ($blocks as $b)
        @php($pct = $b->capacity() ? round($b->containers_count / $b->capacity() * 100) : 0)
        <div style="display:grid;grid-template-columns:60px 1fr 110px;gap:10px;align-items:center;padding:6px 0">
          <a href="{{ route('yard.show', $b) }}"><b>{{ $b->code }}</b></a>
          <div @class(['meter', 'hi' => $pct >= 70, 'full' => $pct >= 90])><i style="width:{{ $pct }}%"></i></div>
          <span class="num hint">{{ $b->containers_count }}/{{ $b->capacity() }} ({{ $pct }}%)</span>
        </div>
      @empty
        <p class="empty">Belum ada block yard.</p>
      @endforelse
      <h2 style="margin-top:18px">Isi yard per kategori</h2>
      <table class="tbl"><thead><tr><th>Kategori</th><th>Isi/Kosong</th><th class="num">Jumlah</th></tr></thead><tbody>
      @forelse ($byCategory as $r)
        <tr><td>{{ \App\Models\Container::CATEGORIES[$r->category] ?? $r->category }}</td><td>{{ $r->full_empty === 'F' ? 'Full' : 'Empty' }}</td><td class="num">{{ $r->total }}</td></tr>
      @empty
        <tr><td colspan="3" class="empty">Yard kosong.</td></tr>
      @endforelse
      </tbody></table>
    </section>
    <section class="panel">
      <h2>Kapal sandar &amp; rencana</h2>
      @forelse ($voyages as $v)
        <div style="padding:8px 0;border-bottom:1px solid var(--rule)">
          <div class="row" style="justify-content:space-between"><b>{{ $v->vessel->name }}</b><span class="tag {{ $v->status }}">{{ $v->statusLabel() }}</span></div>
          <div class="hint">Voy {{ $v->voyage_no }} · {{ $v->berth ?: 'dermaga belum ditentukan' }} · ETA {{ $v->eta?->format('d/m H:i') ?? '-' }}</div>
        </div>
      @empty
        <p class="empty">Tidak ada voyage aktif.</p>
      @endforelse
    </section>
  </div>
  <section class="panel">
    <h2>Aktivitas terakhir</h2>
    <div class="scroll"><table class="tbl"><thead><tr><th>Waktu</th><th>Kegiatan</th><th>Kontainer</th><th>Detail</th><th>Petugas</th></tr></thead><tbody>
    @forelse ($recent as $e)
      <tr>
        <td class="num">{{ $e->occurred_at->format('d/m H:i') }}</td>
        <td><span class="tag {{ $e->type }}">{{ $e->typeLabel() }}</span></td>
        <td class="mono"><a href="{{ route('containers.show', $e->container->number) }}">{{ $e->container->number }}</a></td>
        <td>@include('containers._event_detail', ['e' => $e])</td>
        <td>{{ $e->user?->name ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="5" class="empty">Belum ada aktivitas.</td></tr>
    @endforelse
    </tbody></table></div>
  </section>
</div>
@endsection
