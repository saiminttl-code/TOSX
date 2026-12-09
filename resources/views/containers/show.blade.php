@extends('layouts.app', ['title' => $container->number])
@section('content')
@php($c = $container)
<div class="head">
  <div><span class="big-no">{{ $c->number }}</span><p class="sub">{{ $c->size }}' {{ \App\Models\Container::TYPES[$c->type] ?? $c->type }} · {{ $c->full_empty === 'F' ? 'Full' : 'Empty' }} · {{ \App\Models\Container::CATEGORIES[$c->category] ?? $c->category }}</p></div>
  <div class="row">
    <span class="tag {{ $c->inYard() ? 'in' : 'out' }}" style="font-size:14px;padding:4px 12px">{{ $c->inYard() ? 'Di yard' : 'Sudah keluar' }}</span>
    @if ($c->inYard() && auth()->user()->hasRole('gate'))<a class="btn" href="{{ route('gate.out', ['nomor' => $c->number]) }}">Gate Out</a>@endif
  </div>
</div>
<div class="cols">
  <section class="panel">
    <h2>Status sekarang</h2>
    @if ($c->inYard())
      <p style="margin:0 0 12px">Lokasi: @if ($c->location())<span class="loc">{{ $c->location() }}</span> <a class="hint" href="{{ route('yard.show', $c->block) }}">lihat block</a>@else<span class="tag wait">Menunggu penempatan</span>@endif</p>
    @endif
    <dl class="kv">
      <dt>Pelayaran</dt><dd>{{ $c->line ?: '-' }}</dd>
      <dt>Voyage</dt><dd>{{ $c->voyage?->label() ?? '-' }}</dd>
      <dt>Berat kotor</dt><dd>{{ $c->gross_weight ? number_format($c->gross_weight, 0, ',', '.').' kg' : '-' }}</dd>
      <dt>Segel</dt><dd>{{ $c->seal_no ?: '-' }}</dd>
      <dt>Kondisi</dt><dd>@if ($c->condition === 'damaged')<span class="tag damaged">Rusak</span>@else Baik @endif</dd>
      <dt>Gate in</dt><dd>{{ $c->gate_in_at?->format('d/m/Y H:i') ?? '-' }}</dd>
      <dt>Gate out</dt><dd>{{ $c->gate_out_at?->format('d/m/Y H:i') ?? '-' }}</dd>
      <dt>Lama di terminal</dt><dd>{{ $c->dwellDays() ?? '-' }} hari</dd>
    </dl>
  </section>
  <section class="panel">
    <h2>Riwayat</h2>
    <ul class="timeline">
    @forelse ($c->events as $e)
      <li>
        <time>{{ $e->occurred_at->format('d/m/Y H:i') }}</time>
        <div><span class="tag {{ $e->type }}">{{ $e->typeLabel() }}</span> @include('containers._event_detail', ['e' => $e])
          <div class="hint">oleh {{ $e->user?->name ?? 'sistem' }}@if ($e->voyage) · {{ $e->voyage->label() }}@endif</div></div>
      </li>
    @empty
      <li class="empty">Belum ada riwayat.</li>
    @endforelse
    </ul>
  </section>
</div>
@endsection
