<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Royalties\ContractAdvances;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Finanzen → Vorschüsse: every advance and zession, when it was opened and recouped */
class RoyaltyAdvanceController extends Controller
{
    public function index(Request $request, ContractAdvances $advances)
    {
        // An unreadable date in the address counts as none
        $date = function (string $key) use ($request) {
            $value = $request->query($key);

            return is_string($value) && Carbon::canBeCreatedFromFormat($value, 'Y-m-d') ? $value : null;
        };
        $search = [
            'q' => is_string($request->query('q')) ? trim($request->query('q')) : '',
            'from' => $date('from'),
            'to' => $date('to'),
        ];
        $all = $advances->search($advances->accounts(), $search['q'], $search['from'], $search['to']);
        $filters = [
            'all' => ['Alle', $all],
            'open' => ['Offen', $all->filter(fn ($a) => $a->open >= 0.005)],
            'settled' => ['Verrechnet', $all->filter(fn ($a) => $a->open < 0.005 && $a->recouped >= 0.005)],
            'note' => ['Zu prüfen', $all->filter(fn ($a) => $a->note !== null)],
        ];
        $filter = array_key_exists((string) $request->query('filter'), $filters) ? $request->query('filter') : 'all';

        return view('admin.royalties.advances', [
            'all' => $all,
            'search' => array_filter($search),
            'accounts' => $filters[$filter][1]->values(),
            'filters' => $filters,
            'filter' => $filter,
        ]);
    }
}
