@extends('admin.layouts.app')

@section('title', 'Vertragskonditionen')

@php
    $rows = old('conditions')
        ?? collect(\App\Services\ContractConditions::defaults())->map(fn ($value, $key) => ['key' => $key, 'value' => $value])->values()->all();
    $rows = \App\Services\ContractPlaceholders::formRows($rows);
@endphp

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-gray-100">Vertragskonditionen</h1>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Der Standard, mit dem neue Verträge und Entwürfe starten. Bereits gespeicherte Werte in Verträgen ändern sich nicht.</p>
    </div>

    @include('admin.partials.contract-conditions-script')
    <form method="POST" action="{{ route('admin.settings.contract-conditions.update') }}" x-data="contractConditionFields(@js($rows), false)">
        @csrf
        <input type="hidden" name="conditions_submitted" value="" x-bind:value="'1'">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            @include('admin.partials.contract-condition-fields', ['field' => 'conditions'])
            @foreach(collect($errors->get('conditions.*'))->flatten()->unique() as $message)
                <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
            @endforeach
        </div>
        <div class="mt-4">
            <button type="submit" class="px-5 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">Speichern</button>
        </div>
    </form>
</div>
@endsection
