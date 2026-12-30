@extends('admin.layouts.app')

@section('title', 'Vorschüsse')

@php
    $chf = fn ($value) => number_format((float) $value, 2, '.', "'");
    $card = 'bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700';
    $types = [
        'zession' => ['Zession', 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300'],
        'advance' => ['Vorschuss', 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300'],
        'recouped' => ['verrechnet', 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300'],
    ];
@endphp

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">Vorschüsse</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Alle Vorschüsse und Zessionen aus den Verträgen: wann eröffnet, in welcher Abrechnung verrechnet und was noch offen ist. Entwürfe von Abrechnungen zählen erst, wenn sie abgeschlossen sind.</p>
</div>

<form method="GET" action="{{ route('admin.royalties.advances') }}" class="{{ $card }} p-4 mb-6 flex flex-wrap items-end gap-3">
    @if($filter !== 'all') <input type="hidden" name="filter" value="{{ $filter }}"> @endif
    <div class="flex-1 min-w-0">
        <label for="q" class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Künstler:in, Produkt oder Vertrag</label>
        <input type="search" name="q" id="q" value="{{ $search['q'] ?? '' }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label for="from" class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Eröffnet von</label>
        <input type="date" name="from" id="from" value="{{ $search['from'] ?? '' }}" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500">
    </div>
    <div>
        <label for="to" class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">bis</label>
        <input type="date" name="to" id="to" value="{{ $search['to'] ?? '' }}" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500">
    </div>
    <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Suchen</button>
    @if($search)
        <a href="{{ route('admin.royalties.advances', $filter === 'all' ? [] : ['filter' => $filter]) }}" class="py-2 text-sm text-gray-500 dark:text-gray-400 hover:underline">Zurücksetzen</a>
    @endif
</form>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    @foreach(['Eröffnet' => $all->sum('advanced'), 'Verrechnet' => $all->sum('recouped'), 'Noch offen' => $all->sum('open')] as $label => $value)
        <div class="{{ $card }} p-4">
            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $label }}{{ $search ? ' (Suchergebnis)' : '' }}</p>
            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100 tabular-nums">CHF {{ $chf($value) }}</p>
        </div>
    @endforeach
</div>

<div class="flex flex-wrap gap-2 mb-4">
    @foreach($filters as $key => [$label, $list])
        <a href="{{ route('admin.royalties.advances', $search + ($key === 'all' ? [] : ['filter' => $key])) }}"
           class="px-3 py-1.5 text-xs rounded-lg border {{ $filter === $key ? 'bg-blue-600 border-blue-600 text-white' : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700' }}">{{ $label }} ({{ $list->count() }})</a>
    @endforeach
</div>

@forelse($accounts as $account)
    @php $contract = $account->contract; @endphp
    <div class="{{ $card }} overflow-hidden mb-4">
        <div class="px-5 py-3 border-b border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div class="min-w-0">
                <a href="{{ route('admin.contracts.show', $contract) }}" class="text-sm font-medium text-blue-600 dark:text-blue-400 hover:underline">{{ $contract->title }}</a>
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                    {{ collect([$contract->contract_number, $contract->parties->map(fn ($p) => $p->organization?->primary_name ?? $p->contact?->full_name)->filter()->unique()->join(', ')])->filter()->join(' · ') }}
                </p>
                @if($contract->releases->isNotEmpty())
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Produkte: {{ $contract->releases->pluck('title')->join(', ') }}</p>
                @endif
            </div>
            <div class="text-sm tabular-nums whitespace-nowrap {{ $account->open >= 0.005 ? 'font-medium text-gray-900 dark:text-gray-100' : 'text-gray-500 dark:text-gray-400' }}">
                {{ $account->open >= 0.005 ? 'offen CHF ' . $chf($account->open) : ($account->recouped >= 0.005 ? 'vollständig verrechnet' : 'nichts offen') }}
            </div>
        </div>
        @if($account->note)
            <p class="px-5 py-2 text-xs text-amber-600 dark:text-amber-400">
                {{ $account->note }}
                @if($contract->has_zession && !$contract->advances->contains('from_zession', true)) Zession im Vertrag: {{ $contract->zession_currency }} {{ $chf($contract->zession_amount) }}. @endif
            </p>
        @endif
        @if($account->movements->isNotEmpty())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700/50">
                        <tr class="text-xs text-gray-500 dark:text-gray-400 text-left">
                            <th class="px-5 py-2 font-medium">Datum</th>
                            <th class="px-3 py-2 font-medium">Art</th>
                            <th class="px-3 py-2 font-medium">Beschreibung</th>
                            <th class="px-3 py-2 font-medium text-right">CHF</th>
                            <th class="px-5 py-2 font-medium text-right">offen danach</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @foreach($account->movements as $movement)
                            @php [$typeLabel, $typeClass] = $types[$movement->type]; @endphp
                            <tr>
                                <td class="px-5 py-2 text-gray-700 dark:text-gray-300 whitespace-nowrap">{{ \Illuminate\Support\Carbon::parse($movement->date)->format('d.m.Y') }}</td>
                                <td class="px-3 py-2"><span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $typeClass }}">{{ $typeLabel }}</span></td>
                                <td class="px-3 py-2 text-gray-900 dark:text-gray-100">
                                    @if($movement->statement_id)
                                        <a href="{{ route('admin.royalties.statements.show', $movement->statement_id) }}" class="text-blue-600 dark:text-blue-400 hover:underline">{{ $movement->text }}</a>
                                    @else
                                        {{ $movement->text }}
                                        @if($movement->recorded_at)<span class="block text-xs text-gray-500 dark:text-gray-400">im Tool erfasst am {{ $movement->recorded_at->timezone('Europe/Zurich')->format('d.m.Y') }}</span>@endif
                                    @endif
                                </td>
                                <td class="px-3 py-2 text-right tabular-nums whitespace-nowrap text-gray-900 dark:text-gray-100">{{ $movement->amount < 0 ? '−' : '+' }} {{ $chf(abs($movement->amount)) }}</td>
                                <td class="px-5 py-2 text-right tabular-nums whitespace-nowrap text-gray-500 dark:text-gray-400">{{ $chf(max(0, $movement->balance)) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@empty
    <div class="{{ $card }} px-5 py-6 text-sm text-gray-500 dark:text-gray-400">{{ $search ? 'Nichts gefunden.' : ($filter === 'all' ? 'Noch keine Vorschüsse oder Zessionen in den Verträgen.' : 'Keine in dieser Auswahl.') }}</div>
@endforelse
@endsection
