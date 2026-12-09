<?php

namespace App\Http\Controllers;

use App\Models\Vessel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VesselController extends Controller
{
    public function index(): View
    {
        $vessels = Vessel::withCount('voyages')->orderBy('name')->get();

        return view('vessels.index', compact('vessels'));
    }

    public function store(Request $request): RedirectResponse
    {
        Vessel::create($this->validated($request));

        return back()->with('status', 'Kapal ditambahkan.');
    }

    public function edit(Vessel $vessel): View
    {
        return view('vessels.edit', compact('vessel'));
    }

    public function update(Request $request, Vessel $vessel): RedirectResponse
    {
        $vessel->update($this->validated($request, $vessel));

        return redirect()->route('vessels.index')->with('status', 'Data kapal disimpan.');
    }

    private function validated(Request $request, ?Vessel $vessel = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'call_sign' => ['nullable', 'string', 'max:20'],
            'imo' => ['nullable', 'digits:7', Rule::unique('vessels', 'imo')->ignore($vessel)],
            'line' => ['nullable', 'string', 'max:50'],
        ], [], ['name' => 'nama kapal', 'imo' => 'nomor IMO', 'line' => 'pelayaran']);
    }
}
