@extends('layouts.app', ['title' => 'Kontainer'])
@section('content')
<div class="head">
  <div><h1>Pencarian Kontainer</h1><p class="sub">{{ $containers->total() }} kontainer ditemukan.</p></div>
</div>
<section class="panel">
  <form class="filters" method="GET">
    <input type="search" name="q" value="{{ $q }}" placeholder="Nomor kontainer (boleh sebagian)" style="text-transform:uppercase">
    <select name="status" aria-label="Status">
      <option value="in_yard" @selected(($filters['status'] ?? 'in_yard') === 'in_yard')>Di yard</option>
      <option value="out" @selected(($filters['status'] ?? '') === 'out')>Sudah keluar</option>
      <option value="semua" @selected(($filters['status'] ?? '') === 'semua')>Semua status</option>
    </select>
    <select name="category" aria-label="Kategori"><option value="">Semua kategori</option>@foreach (\App\Models\Container::CATEGORIES as $k => $l)<option value="{{ $k }}" @selected(($filters['category'] ?? '') === $k)>{{ $l }}</option>@endforeach</select>
    <select name="full_empty" aria-label="Isi/kosong"><option value="">Full & empty</option><option value="F" @selected(($filters['full_empty'] ?? '') === 'F')>Full</option><option value="E" @selected(($filters['full_empty'] ?? '') === 'E')>Empty</option></select>
    <select name="yard_block_id" aria-label="Block"><option value="">Semua block</option>@foreach ($blocks as $b)<option value="{{ $b->id }}" @selected(($filters['yard_block_id'] ?? '') == $b->id)>Block {{ $b->code }}</option>@endforeach</select>
    <select name="voyage_id" aria-label="Voyage"><option value="">Semua voyage</option>@foreach ($voyages as $v)<option value="{{ $v->id }}" @selected(($filters['voyage_id'] ?? '') == $v->id)>{{ $v->label() }}</option>@endforeach</select>
    <button class="btn pri">Cari</button>
  </form>
  <div class="scroll"><table class="tbl"><thead><tr><th>Kontainer</th><th>Ukuran/tipe</th><th>F/E</th><th>Kategori</th><th>Pelayaran</th><th>Voyage</th><th>Lokasi</th><th>Gate in</th><th class="num">Hari</th><th>Status</th></tr></thead><tbody>
  @forelse ($containers as $c)
    <tr>
      <td class="mono"><a href="{{ route('containers.show', $c->number) }}">{{ $c->number }}</a></td>
      <td>{{ $c->size }}' {{ $c->type }}</td>
      <td>{{ $c->full_empty }}</td>
      <td>{{ \App\Models\Container::CATEGORIES[$c->category] ?? $c->category }}</td>
      <td>{{ $c->line ?: '-' }}</td>
      <td>{{ $c->voyage?->label() ?? '-' }}</td>
      <td class="mono">@if ($c->inYard()){!! $c->location() ? e($c->location()) : '<span class="tag wait">Menunggu</span>' !!}@else - @endif</td>
      <td class="num">{{ $c->gate_in_at?->format('d/m/y H:i') }}</td>
      <td class="num">{{ $c->dwellDays() }}</td>
      <td><span class="tag {{ $c->inYard() ? 'in' : 'out' }}">{{ $c->inYard() ? 'Di yard' : 'Keluar' }}</span></td>
    </tr>
  @empty
    <tr><td colspan="10" class="empty">Tidak ada kontainer yang cocok.</td></tr>
  @endforelse
  </tbody></table></div>
  <div class="pager">{{ $containers->links('partials.pager') }}</div>
</section>
@endsection
