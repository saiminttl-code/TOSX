<?php

namespace App\Http\Controllers;

use App\Models\Vessel;
use App\Models\Voyage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VoyageController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $voyages = Voyage::with('vessel')->withCount(['containers' => fn ($q) => $q->where('status', 'in_yard')])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByRaw("case status when 'berthed' then 0 when 'planned' then 1 else 2 end")
            ->orderByDesc('eta')
            ->paginate(25)->withQueryString();

        $vessels = Vessel::orderBy('name')->get();

        return view('voyages.index', compact('voyages', 'vessels', 'status'));
    }

    public function store(Request $request): RedirectResponse
    {
        Voyage::create($this->validated($request));

        return back()->with('status', 'Voyage ditambahkan.');
    }

    public function edit(Voyage $voyage): View
    {
        $vessels = Vessel::orderBy('name')->get();

        return view('voyages.edit', compact('voyage', 'vessels'));
    }

    public function update(Request $request, Voyage $voyage): RedirectResponse
    {
        $voyage->update($this->validated($request, $voyage));

        return redirect()->route('voyages.index')->with('status', 'Voyage disimpan.');
    }

    private function validated(Request $request, ?Voyage $voyage = null): array
    {
        return $request->validate([
            'vessel_id' => ['required', 'exists:vessels,id'],
            'voyage_no' => ['required', 'string', 'max:30',
                Rule::unique('voyages')->where('vessel_id', $request->input('vessel_id'))->ignore($voyage)],
            'berth' => ['nullable', 'string', 'max:30'],
            'eta' => ['nullable', 'date'],
            'etd' => ['nullable', 'date', 'after_or_equal:eta'],
            'ata' => ['nullable', 'date'],
            'atd' => ['nullable', 'date', 'after_or_equal:ata'],
            'status' => ['required', Rule::in(array_keys(Voyage::STATUSES))],
        ], [
            'voyage_no.unique' => 'Nomor voyage ini sudah ada untuk kapal tersebut.',
        ], ['vessel_id' => 'kapal', 'voyage_no' => 'nomor voyage', 'berth' => 'dermaga']);
    }
}
