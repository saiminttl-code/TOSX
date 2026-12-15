<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\ContainerEvent;
use App\Models\Voyage;
use App\Models\YardBlock;
use App\Rules\ContainerNumberRule;
use App\Services\GateService;
use App\Support\ContainerNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class GateController extends Controller
{
    public function __construct(private GateService $gate) {}

    public function index(Request $request): View
    {
        $date = Carbon::parse($request->query('tanggal', today()->toDateString()));

        $events = ContainerEvent::with('container', 'user')
            ->whereIn('type', ['gate_in', 'gate_out'])
            ->whereBetween('occurred_at', [$date->copy()->startOfDay(), $date->copy()->endOfDay()])
            ->latest('occurred_at')->latest('id')->get();

        return view('gate.index', compact('events', 'date'));
    }

    public function createIn(): View
    {
        return view('gate.in', [
            'voyages' => Voyage::with('vessel')->where('status', '!=', 'departed')->orderBy('eta')->get(),
            'blocks' => YardBlock::orderBy('code')->get(),
        ]);
    }

    public function storeIn(Request $request): RedirectResponse
    {
        $request->merge(['number' => ContainerNumber::normalize($request->input('number'))]);

        $data = $request->validate([
            'number' => ['required', new ContainerNumberRule],
            'size' => ['required', Rule::in(array_keys(Container::SIZES))],
            'type' => ['required', Rule::in(array_keys(Container::TYPES))],
            'line' => ['nullable', 'string', 'max:50'],
            'full_empty' => ['required', Rule::in(['F', 'E'])],
            'category' => ['required', Rule::in(array_keys(Container::CATEGORIES))],
            'voyage_id' => ['nullable', 'exists:voyages,id'],
            'gross_weight' => ['nullable', 'integer', 'min:0', 'max:60000'],
            'seal_no' => ['nullable', 'string', 'max:30'],
            'condition' => ['required', Rule::in(array_keys(Container::CONDITIONS))],
            'truck_no' => ['required', 'string', 'max:20'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
            'yard_block_id' => ['nullable', 'exists:yard_blocks,id'],
            'bay' => ['nullable', 'integer', 'min:1', 'required_with:row,tier'],
            'row' => ['nullable', 'integer', 'min:1', 'required_with:bay,tier'],
            'tier' => ['nullable', 'integer', 'min:1', 'required_with:bay,row'],
        ], [], [
            'number' => 'nomor kontainer', 'size' => 'ukuran', 'type' => 'tipe', 'line' => 'pelayaran',
            'full_empty' => 'isi/kosong', 'category' => 'kategori', 'gross_weight' => 'berat kotor',
            'condition' => 'kondisi', 'truck_no' => 'nomor truk', 'driver_name' => 'nama sopir',
        ]);

        if (($data['bay'] ?? null) && empty($data['yard_block_id'])) {
            throw ValidationException::withMessages(['yard_block_id' => 'Pilih block dulu bila mengisi bay/row/tier.']);
        }

        $container = $this->gate->gateIn($data, $request->user());

        $where = $container->location() ? 'di '.$container->location() : 'menunggu penempatan di yard';

        return redirect()->route('gate.in')->with('status', "Gate in {$container->number} berhasil, {$where}.");
    }

    public function createOut(Request $request): View
    {
        $container = null;
        if ($q = $request->query('nomor')) {
            $container = Container::with('block', 'voyage.vessel')->where('number', ContainerNumber::normalize($q))->first();
        }

        return view('gate.out', compact('container'));
    }

    public function storeOut(Request $request): RedirectResponse
    {
        $request->merge(['number' => ContainerNumber::normalize($request->input('number'))]);

        $data = $request->validate([
            'number' => ['required', 'string'],
            'truck_no' => ['required', 'string', 'max:20'],
            'driver_name' => ['nullable', 'string', 'max:100'],
            'seal_no' => ['nullable', 'string', 'max:30'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], ['number' => 'nomor kontainer', 'truck_no' => 'nomor truk']);

        $container = Container::where('number', $data['number'])->first();
        if (! $container) {
            throw ValidationException::withMessages(['number' => "Kontainer {$data['number']} tidak ditemukan."]);
        }

        $this->gate->gateOut($container, $data, $request->user());

        return redirect()->route('gate.out')->with('status', "Gate out {$container->number} berhasil.");
    }
}
