@extends('layouts.app', ['title' => 'Yard'])
@section('content')
@php($u = auth()->user())
<div class="head">
  <div><h1>Yard</h1><p class="sub">Lokasi ditulis BLOCK-BAY-ROW-TIER, contoh A-03-02-1.</p></div>
</div>
<div class="stack">
  <div class="blocks">
    @forelse ($blocks as $b)
      @php($pct = $b->capacity() ? round($b->containers_count / $b->capacity() * 100) : 0)
      <a class="panel blk" href="{{ route('yard.show', $b) }}">
        <div class="row" style="justify-content:space-between"><h3>{{ $b->code }}</h3><span class="num hint">{{ $b->containers_count }}/{{ $b->capacity() }}</span></div>
        <div @class(['meter', 'hi' => $pct >= 70, 'full' => $pct >= 90])><i style="width:{{ $pct }}%"></i></div>
        <span class="hint">{{ $b->bays }} bay × {{ $b->rows }} row × {{ $b->tiers }} tier @if ($b->notes)· {{ $b->notes }}@endif</span>
      </a>
    @empty
      <p class="empty">Belum ada block. @if ($u->hasRole('planner'))Buat block di bawah.@endif</p>
    @endforelse
  </div>
  <div class="cols">
    <section class="panel">
      <h2>Menunggu penempatan ({{ $unplaced->count() }})</h2>
      <div class="scroll"><table class="tbl"><thead><tr><th>Kontainer</th><th>Ukuran</th><th>F/E</th><th>Gate in</th></tr></thead><tbody>
      @forelse ($unplaced as $c)
        <tr><td class="mono"><a href="{{ route('containers.show', $c->number) }}">{{ $c->number }}</a></td><td>{{ $c->size }}' {{ $c->type }}</td><td>{{ $c->full_empty }}</td><td class="num">{{ $c->gate_in_at?->format('d/m H:i') }}</td></tr>
      @empty
        <tr><td colspan="4" class="empty">Semua kontainer sudah punya lokasi.</td></tr>
      @endforelse
      </tbody></table></div>
    </section>
    <div class="stack">
      @if ($u->hasRole('yard') && $blocks->isNotEmpty())
      <section class="panel"><h2>Tempatkan / pindahkan kontainer</h2>@include('yard._place_form', ['number' => $unplaced->first()?->number])</section>
      @endif
      @if ($u->hasRole('planner'))
      <details class="panel add" @if ($blocks->isEmpty()) open @endif>
        <summary class="btn">+ Block baru</summary>
        <form method="POST" action="{{ route('yard.blocks.store') }}" class="f">
          @csrf
          <div class="grid4">
            <label>Kode<input name="code" maxlength="10" required value="{{ old('code') }}" placeholder="D"></label>
            <label>Jumlah bay<input type="number" name="bays" min="1" max="99" required value="{{ old('bays', 10) }}"></label>
            <label>Jumlah row<input type="number" name="rows" min="1" max="20" required value="{{ old('rows', 6) }}"></label>
            <label>Tier maks<input type="number" name="tiers" min="1" max="9" required value="{{ old('tiers', 5) }}"></label>
          </div>
          <label>Keterangan<input name="notes" maxlength="200" value="{{ old('notes') }}" placeholder="mis. khusus reefer"></label>
          <div class="row end"><button class="btn pri">Buat block</button></div>
        </form>
      </details>
      @endif
    </div>
  </div>
</div>
@endsection
