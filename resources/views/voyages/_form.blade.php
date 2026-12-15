@php($dt = fn ($f) => old($f, isset($voyage) && $voyage?->$f ? $voyage->$f->format('Y-m-d\TH:i') : ''))
<div class="grid3">
  <label>Kapal<select name="vessel_id" required><option value="">— pilih —</option>@foreach ($vessels as $v)<option value="{{ $v->id }}" @selected(old('vessel_id', $voyage->vessel_id ?? '') == $v->id)>{{ $v->name }}</option>@endforeach</select></label>
  <label>Nomor voyage<input name="voyage_no" maxlength="30" required value="{{ old('voyage_no', $voyage->voyage_no ?? '') }}" placeholder="mis. 012N"></label>
  <label>Dermaga<input name="berth" maxlength="30" value="{{ old('berth', $voyage->berth ?? '') }}"></label>
</div>
<div class="grid4">
  <label>ETA<input type="datetime-local" name="eta" value="{{ $dt('eta') }}"></label>
  <label>ETD<input type="datetime-local" name="etd" value="{{ $dt('etd') }}"></label>
  <label>ATA (aktual tiba)<input type="datetime-local" name="ata" value="{{ $dt('ata') }}"></label>
  <label>ATD (aktual berangkat)<input type="datetime-local" name="atd" value="{{ $dt('atd') }}"></label>
</div>
<label>Status
  <div class="seg">@foreach (\App\Models\Voyage::STATUSES as $k => $l)<label><input type="radio" name="status" value="{{ $k }}" @checked(old('status', $voyage->status ?? 'planned') === $k)> {{ $l }}</label>@endforeach</div>
</label>
