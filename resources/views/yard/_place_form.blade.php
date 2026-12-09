<form method="POST" action="{{ route('yard.place') }}" class="f">
  @csrf
  <label>Nomor kontainer<input class="cno" name="number" value="{{ old('number', $number ?? '') }}" required autocomplete="off" style="font-size:16px"></label>
  <div class="grid4">
    <label>Block<select name="yard_block_id" required>@foreach ($blocks as $b)<option value="{{ $b->id }}" @selected(old('yard_block_id', $blockId ?? null) == $b->id)>{{ $b->code }}</option>@endforeach</select></label>
    <label>Bay<input type="number" name="bay" min="1" value="{{ old('bay') }}"></label>
    <label>Row<input type="number" name="row" min="1" value="{{ old('row') }}"></label>
    <label>Tier<input type="number" name="tier" min="1" value="{{ old('tier') }}"></label>
  </div>
  <p class="hint" style="margin:0">Kosongkan bay/row/tier untuk memakai slot kosong otomatis.</p>
  <label>Catatan<input name="notes" maxlength="500" value="{{ old('notes') }}"></label>
  <div class="row end"><button type="button" class="btn" data-suggest="{{ route('yard.suggest', '__ID__') }}">Saran slot</button><button class="btn pri">Tempatkan / pindahkan</button></div>
</form>
