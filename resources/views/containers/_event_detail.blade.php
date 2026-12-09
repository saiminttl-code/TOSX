@if ($e->truck_no)Truk {{ $e->truck_no }}@if ($e->driver_name) ({{ $e->driver_name }})@endif. @endif
@if ($e->location_from || $e->location_to)<span class="mono">{{ $e->location_from ?: '—' }} → {{ $e->location_to ?: ($e->type === 'gate_out' ? 'keluar' : '—') }}</span>. @endif
@if ($e->seal_no)Segel {{ $e->seal_no }}. @endif
@if ($e->condition === 'damaged')<span class="tag damaged">Rusak</span> @endif
@if ($e->notes)<span class="hint">{{ $e->notes }}</span>@endif
