<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Royalties\ContractAdvances;
use Illuminate\Http\Request;

/** Finanzen → Vorschüsse: every advance and zession, when it was opened and recouped */
class RoyaltyAdvanceController extends Controller
{
    public function index(Request $request, ContractAdvances $advances)
    {
        $all = $advances->accounts();
        $filters = [
            'all' => ['Alle', $all],
            'open' => ['Offen', $all->filter(fn ($a) => $a->open >= 0.005)],
            'settled' => ['Verrechnet', $all->filter(fn ($a) => $a->open < 0.005 && $a->recouped >= 0.005)],
            'note' => ['Zu prüfen', $all->filter(fn ($a) => $a->note !== null)],
        ];
        $filter = array_key_exists((string) $request->query('filter'), $filters) ? $request->query('filter') : 'all';

        return view('admin.royalties.advances', [
            'all' => $all,
            'accounts' => $filters[$filter][1]->values(),
            'filters' => $filters,
            'filter' => $filter,
        ]);
    }
}
