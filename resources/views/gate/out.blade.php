@extends('layouts.app', ['title' => 'Gate Out'])
@section('content')
<div class="head">
  <div><h1>Gate Out</h1><p class="sub">Catat kontainer yang keluar terminal.</p></div>
  <a class="btn" href="{{ route('gate.index') }}">Transaksi hari ini</a>
</div>
<div class="cols">
  <section class="panel">
    <form method="GET" action="{{ route('gate.out') }}" class="f">
      <label>Cari nomor kontainer
        <div class="row" style="flex-wrap:nowrap"><input class="cno" name="nomor" value="{{ request('nomor') }}" required autofocus autocomplete="off"><button class="btn">Cari</button></div>
      </label>
    </form>
    @if (request('nomor') && ! $container)
      <p class="err" style="margin-top:12px">Kontainer tidak ditemukan.</p>
    @elseif ($container)
      <div style="margin-top:16px" class="stack">
        <div class="row" style="justify-content:space-between">
          <span class="big-no">{{ $container->number }}</span>
          <span class="tag {{ $container->inYard() ? 'in' : 'out' }}">{{ $container->inYard() ? 'Di yard' : 'Sudah keluar' }}</span>
        </div>
        <dl class="kv">
          <dt>Ukuran/tipe</dt><dd>{{ $container->size }}' {{ $container->type }} · {{ $container->full_empty === 'F' ? 'Full' : 'Empty' }}</dd>
          <dt>Kategori</dt><dd>{{ \App\Models\Container::CATEGORIES[$container->category] ?? $container->category }}</dd>
          <dt>Lokasi</dt><dd class="mono">{{ $container->location() ?? 'Belum ditempatkan' }}</dd>
          <dt>Voyage</dt><dd>{{ $container->voyage?->label() ?? '-' }}</dd>
          <dt>Gate in</dt><dd>{{ $container->gate_in_at?->format('d/m/Y H:i') ?? '-' }} ({{ $container->dwellDays() }} hari)</dd>
        </dl>
      </div>
    @endif
  </section>
  @if ($container?->inYard())
  <form method="POST" action="{{ route('gate.out.store') }}" class="panel f">
    @csrf
    <input type="hidden" name="number" value="{{ $container->number }}">
    <h2>Keluarkan {{ $container->number }}</h2>
    <div class="grid2">
      <label>Nomor truk<input name="truck_no" value="{{ old('truck_no') }}" maxlength="20" required style="text-transform:uppercase"></label>
      <label>Nama sopir<input name="driver_name" value="{{ old('driver_name') }}" maxlength="100"></label>
    </div>
    <label>Nomor segel<input name="seal_no" value="{{ old('seal_no', $container->seal_no) }}" maxlength="30"></label>
    <label>Catatan<textarea name="notes" rows="2" maxlength="500">{{ old('notes') }}</textarea></label>
    <div class="row end"><button class="btn pri big">Simpan Gate Out</button></div>
  </form>
  @endif
</div>
@endsection
