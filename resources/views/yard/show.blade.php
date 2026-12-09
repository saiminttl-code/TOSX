@extends('layouts.app', ['title' => 'Block '.$block->code])
@section('content')
<div class="head">
  <div><h1>Block {{ $block->code }}</h1><p class="sub">{{ $containers->count() }} dari {{ $block->capacity() }} slot terisi · {{ $block->bays }} bay × {{ $block->rows }} row × {{ $block->tiers }} tier</p></div>
  <div class="row">@foreach ($blocks as $b)<a class="btn sm {{ $b->is($block) ? 'pri' : '' }}" href="{{ route('yard.show', $b) }}">{{ $b->code }}</a>@endforeach</div>
</div>
<div class="stack">
  <section class="panel scroll">
    <div class="legend" style="margin-bottom:10px"><span>Kolom = bay, baris = row. Kotak berisi tumpukan, paling atas = tier tertinggi.</span><span>Angka kanan bawah = tinggi tumpukan.</span><span style="color:var(--mute)">Abu-abu = empty</span></div>
    <div class="map" style="grid-template-columns:40px repeat({{ $block->bays }}, minmax(96px,1fr))">
      <div></div>
      @for ($bay = 1; $bay <= $block->bays; $bay++)<div class="h">Bay {{ sprintf('%02d', $bay) }}</div>@endfor
      @for ($row = 1; $row <= $block->rows; $row++)
        <div class="h" style="align-self:center">R{{ $row }}</div>
        @for ($bay = 1; $bay <= $block->bays; $bay++)
          @php($stack = $stacks[$bay][$row] ?? [])
          <div @class(['cell', 'full' => count($stack) >= $block->tiers]) data-h="{{ count($stack) }}" title="{{ $block->code }}-{{ sprintf('%02d-%02d', $bay, $row) }}">
            @foreach (array_reverse($stack) as $c)
              <span class="ct {{ $c->full_empty }}">{{ $c->tier }} <a href="{{ route('containers.show', $c->number) }}">{{ $c->number }}</a></span>
            @endforeach
            @if (count($stack))<b>{{ count($stack) }}/{{ $block->tiers }}</b>@endif
          </div>
        @endfor
      @endfor
    </div>
  </section>
  @if (auth()->user()->hasRole('yard'))
  <section class="panel" style="max-width:640px"><h2>Tempatkan / pindahkan kontainer</h2>@include('yard._place_form', ['blockId' => $block->id])</section>
  @endif
</div>
@endsection
