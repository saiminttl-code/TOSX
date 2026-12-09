<div class="grid2">
  <label>Nama kapal<input name="name" maxlength="100" required value="{{ old('name', $vessel->name ?? '') }}"></label>
  <label>Pelayaran / operator<input name="line" maxlength="50" value="{{ old('line', $vessel->line ?? '') }}"></label>
  <label>Call sign<input name="call_sign" maxlength="20" value="{{ old('call_sign', $vessel->call_sign ?? '') }}"></label>
  <label>Nomor IMO (7 angka)<input name="imo" inputmode="numeric" maxlength="7" value="{{ old('imo', $vessel->imo ?? '') }}"></label>
</div>
