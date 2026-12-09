<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\Voyage;
use App\Models\YardBlock;
use App\Support\ContainerNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContainerController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $q = ContainerNumber::normalize($request->query('q'));

        // Nomor lengkap yang cocok langsung dibuka detailnya.
        if (strlen($q) === 11 && Container::where('number', $q)->exists()) {
            return redirect()->route('containers.show', $q);
        }

        $filters = $request->only(['status', 'category', 'voyage_id', 'yard_block_id', 'full_empty']);

        $containers = Container::with('block', 'voyage.vessel')
            ->when($q, fn ($s) => $s->where('number', 'like', "%{$q}%"))
            ->when($filters['status'] ?? 'in_yard', fn ($s, $v) => $v === 'semua' ? $s : $s->where('status', $v))
            ->when($filters['category'] ?? null, fn ($s, $v) => $s->where('category', $v))
            ->when($filters['full_empty'] ?? null, fn ($s, $v) => $s->where('full_empty', $v))
            ->when($filters['voyage_id'] ?? null, fn ($s, $v) => $s->where('voyage_id', $v))
            ->when($filters['yard_block_id'] ?? null, fn ($s, $v) => $s->where('yard_block_id', $v))
            ->orderByDesc('gate_in_at')
            ->paginate(50)->withQueryString();

        return view('containers.index', [
            'containers' => $containers,
            'q' => $q,
            'filters' => $filters,
            'voyages' => Voyage::with('vessel')->orderByDesc('eta')->limit(50)->get(),
            'blocks' => YardBlock::orderBy('code')->get(),
        ]);
    }

    public function show(string $number): View
    {
        $container = Container::with(['block', 'voyage.vessel', 'events.user', 'events.voyage.vessel'])
            ->where('number', ContainerNumber::normalize($number))->firstOrFail();

        return view('containers.show', compact('container'));
    }
}
