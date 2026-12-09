@extends('layouts.app', ['title' => 'Gate In'])
@section('content')
<div class="head">
  <div><h1>Gate In</h1><p class="sub">Catat kontainer yang masuk terminal.</p></div>
  <a class="btn" href="{{ route('gate.index') }}">Transaksi hari ini</a>
</div>
<form method="POST" action="{{ route('gate.in.store') }}" class="f stack">
  @csrf
  <div class="cols">
    <fieldset class="panel">
      <legend>Kontainer</legend>
      <label>Nomor kontainer
        <input class="cno" name="number" value="{{ old('number') }}" maxlength="13" required autofocus placeholder="CSQU3054383" data-check="cno-msg" autocomplete="off">
        <span id="cno-msg" class="hint" aria-live="polite"></span>
      </label>
      <div class="grid2">
        <label>Ukuran
          <div class="seg">@foreach (\App\Models\Container::SIZES as $k => $l)<label><input type="radio" name="size" value="{{ $k }}" @checked(old('size', 20) == $k) required> {{ $l }}</label>@endforeach</div>
        </label>
        <label>Tipe
          <select name="type" required>@foreach (\App\Models\Container::TYPES as $k => $l)<option value="{{ $k }}" @selected(old('type', 'GP') === $k)>{{ $l }}</option>@endforeach</select>
        </label>
      </div>
      <div class="grid2">
        <label>Isi / kosong
          <div class="seg"><label><input type="radio" name="full_empty" value="F" @checked(old('full_empty', 'F') === 'F')> Full</label><label><input type="radio" name="full_empty" value="E" @checked(old('full_empty') === 'E')> Empty</label></div>
        </label>
        <label>Kategori
          <select name="category" required>@foreach (\App\Models\Container::CATEGORIES as $k => $l)<option value="{{ $k }}" @selected(old('category', 'export') === $k)>{{ $l }}</option>@endforeach</select>
        </label>
      </div>
      <div class="grid2">
        <label>Pelayaran / pemilik<input name="line" value="{{ old('line') }}" maxlength="50" placeholder="mis. MSK, SPIL"></label>
        <label>Berat kotor (kg)<input type="number" name="gross_weight" value="{{ old('gross_weight') }}" min="0" max="60000"></label>
      </div>
      <label>Voyage (untuk ekspor/impor)
        <select name="voyage_id"><option value="">— tidak ada —</option>@foreach ($voyages as $v)<option value="{{ $v->id }}" @selected(old('voyage_id') == $v->id)>{{ $v->label() }} ({{ $v->statusLabel() }})</option>@endforeach</select>
      </label>
    </fieldset>
    <div class="stack">
      <fieldset class="panel">
        <legend>Truk &amp; pemeriksaan</legend>
        <div class="grid2">
          <label>Nomor truk<input name="truck_no" value="{{ old('truck_no') }}" maxlength="20" required placeholder="B 1234 XY" style="text-transform:uppercase"></label>
          <label>Nama sopir<input name="driver_name" value="{{ old('driver_name') }}" maxlength="100"></label>
        </div>
        <div class="grid2">
          <label>Nomor segel<input name="seal_no" value="{{ old('seal_no') }}" maxlength="30"></label>
          <label>Kondisi
            <div class="seg">@foreach (\App\Models\Container::CONDITIONS as $k => $l)<label><input type="radio" name="condition" value="{{ $k }}" @checked(old('condition', 'sound') === $k)> {{ $l }}</label>@endforeach</div>
          </label>
        </div>
        <label>Catatan<textarea name="notes" rows="2" maxlength="500" placeholder="mis. penyok pintu kiri">{{ old('notes') }}</textarea></label>
      </fieldset>
      <fieldset class="panel">
        <legend>Penempatan yard (opsional)</legend>
        <p class="hint" style="margin:0">Pilih block saja untuk diisi otomatis ke slot kosong otomatis. Kosongkan bila operator yard yang menempatkan nanti.</p>
        <div class="grid4">
          <label>Block<select name="yard_block_id"><option value="">—</option>@foreach ($blocks as $b)<option value="{{ $b->id }}" @selected(old('yard_block_id') == $b->id)>{{ $b->code }}</option>@endforeach</select></label>
          <label>Bay<input type="number" name="bay" value="{{ old('bay') }}" min="1"></label>
          <label>Row<input type="number" name="row" value="{{ old('row') }}" min="1"></label>
          <label>Tier<input type="number" name="tier" value="{{ old('tier') }}" min="1"></label>
        </div>
        <div><button type="button" class="btn sm" data-suggest="{{ route('yard.suggest', '__ID__') }}">Saran slot kosong</button></div>
      </fieldset>
    </div>
  </div>
  <div class="row end"><button class="btn pri big">Simpan Gate In</button></div>
</form>
@endsection
