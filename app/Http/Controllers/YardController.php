<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\YardBlock;
use App\Services\YardService;
use App\Support\ContainerNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class YardController extends Controller
{
    public function __construct(private YardService $yard) {}

    public function index(): View
    {
        $blocks = YardBlock::withCount('containers')->orderBy('code')->get();
        $unplaced = Container::where('status', 'in_yard')->whereNull('yard_block_id')->orderBy('gate_in_at')->get();

        return view('yard.index', compact('blocks', 'unplaced'));
    }

    public function show(YardBlock $block): View
    {
        $containers = $block->containers()->get();

        // Peta tumpukan: [bay][row] => daftar kontainer urut tier.
        $stacks = [];
        foreach ($containers->sortBy('tier') as $c) {
            $stacks[$c->bay][$c->row][] = $c;
        }

        $blocks = YardBlock::orderBy('code')->get();

        return view('yard.show', compact('block', 'stacks', 'containers', 'blocks'));
    }

    public function storeBlock(Request $request): RedirectResponse
    {
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:10', 'alpha_dash', 'unique:yard_blocks,code'],
            'bays' => ['required', 'integer', 'min:1', 'max:99'],
            'rows' => ['required', 'integer', 'min:1', 'max:20'],
            'tiers' => ['required', 'integer', 'min:1', 'max:9'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [], ['code' => 'kode block', 'rows' => 'jumlah row', 'bays' => 'jumlah bay', 'tiers' => 'jumlah tier']);

        YardBlock::create($data);

        return back()->with('status', "Block {$data['code']} dibuat.");
    }

    public function place(Request $request): RedirectResponse
    {
        $request->merge(['number' => ContainerNumber::normalize($request->input('number'))]);

        $data = $request->validate([
            'number' => ['required', 'string'],
            'yard_block_id' => ['required', 'exists:yard_blocks,id'],
            'bay' => ['nullable', 'integer', 'min:1', 'required_with:row,tier'],
            'row' => ['nullable', 'integer', 'min:1', 'required_with:bay,tier'],
            'tier' => ['nullable', 'integer', 'min:1', 'required_with:bay,row'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], ['number' => 'nomor kontainer', 'yard_block_id' => 'block']);

        $container = Container::where('number', $data['number'])->where('status', 'in_yard')->first();
        if (! $container) {
            throw ValidationException::withMessages(['number' => "Kontainer {$data['number']} tidak ada di yard."]);
        }

        $block = YardBlock::findOrFail($data['yard_block_id']);
        $slot = ($data['bay'] ?? null)
            ? ['bay' => (int) $data['bay'], 'row' => (int) $data['row'], 'tier' => (int) $data['tier']]
            : $this->yard->suggest($block);

        if (! $slot) {
            throw ValidationException::withMessages(['yard_block_id' => "Block {$block->code} sudah penuh."]);
        }

        $container = $this->yard->place($container, $block, $slot['bay'], $slot['row'], $slot['tier'], $request->user(), $data['notes'] ?? null);

        return back()->with('status', "{$container->number} ditempatkan di {$container->location()}.");
    }

    public function suggest(YardBlock $block): JsonResponse
    {
        return response()->json(['slot' => $this->yard->suggest($block)]);
    }
}
