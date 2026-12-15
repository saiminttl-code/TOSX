<?php

namespace App\Http\Controllers;

use App\Models\Container;
use App\Models\ContainerEvent;
use App\Models\Voyage;
use App\Models\YardBlock;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $inYard = Container::where('status', 'in_yard');

        $stats = [
            'in_yard' => (clone $inYard)->count(),
            'unplaced' => (clone $inYard)->whereNull('yard_block_id')->count(),
            'gate_in_today' => ContainerEvent::where('type', 'gate_in')->where('occurred_at', '>=', today())->count(),
            'gate_out_today' => ContainerEvent::where('type', 'gate_out')->where('occurred_at', '>=', today())->count(),
        ];

        $byCategory = (clone $inYard)->selectRaw('category, full_empty, count(*) as total')
            ->groupBy('category', 'full_empty')->get();

        $blocks = YardBlock::withCount('containers')->orderBy('code')->get();

        $voyages = Voyage::with('vessel')->whereIn('status', ['planned', 'berthed'])
            ->orderByRaw("case status when 'berthed' then 0 else 1 end")->orderBy('eta')->limit(8)->get();

        $recent = ContainerEvent::with('container', 'user')->latest('occurred_at')->latest('id')->limit(10)->get();

        return view('dashboard.index', compact('stats', 'byCategory', 'blocks', 'voyages', 'recent'));
    }
}
