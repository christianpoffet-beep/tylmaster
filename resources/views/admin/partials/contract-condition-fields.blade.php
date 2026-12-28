{{--
    The fields of ContractConditions. Needs an Alpine scope with
    contractConditionFields().

    Parameters: $field (posted as $field[key][key|value]), $showStandard
--}}
@php
    $showStandard ??= false;
    $standards = $showStandard ? \App\Services\ContractConditions::defaults() : [];
    $input = 'rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500';
    $months = ['Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'];
@endphp
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    @foreach(\App\Services\ContractConditions::FIELDS as $key => $condition)
        @php $state = "conditions.{$key}"; @endphp
        <div>
            <input type="hidden" name="{{ $field }}[{{ $key }}][key]" value="{{ $key }}">
            <input type="hidden" name="{{ $field }}[{{ $key }}][value]" value="" :value="conditionValue('{{ $key }}')">

            <div class="flex items-baseline justify-between mb-1">
                <span class="text-sm text-gray-700 dark:text-gray-300">{{ $condition['label'] }}</span>
                @if($condition['type'] !== 'text')
                    <button type="button" @click="{{ $state }}.free = !{{ $state }}.free" class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-200" x-text="{{ $state }}.free ? 'Auswahl' : 'Eigener Text'"></button>
                @endif
            </div>

            @if($condition['type'] !== 'text')
            <div x-show="!{{ $state }}.free" class="flex flex-wrap items-center gap-2">
                @if($condition['type'] === 'duration')
                    <input type="number" min="1" max="999" step="1" x-model="{{ $state }}.count" aria-label="{{ $condition['label'] }}: Anzahl" class="w-24 {{ $input }}">
                    <select x-model="{{ $state }}.unit" aria-label="{{ $condition['label'] }}: Einheit" class="flex-1 {{ $input }}">
                        <option value="D">Tage</option>
                        <option value="W">Wochen</option>
                        <option value="M">Monate</option>
                    </select>
                @elseif($condition['type'] === 'monthday')
                    <select x-model="{{ $state }}.day" aria-label="{{ $condition['label'] }}: Tag" class="w-24 {{ $input }}">
                        <option value="">Tag</option>
                        @for($day = 1; $day <= 31; $day++)
                            <option value="{{ sprintf('%02d', $day) }}">{{ $day }}.</option>
                        @endfor
                    </select>
                    <select x-model="{{ $state }}.month" aria-label="{{ $condition['label'] }}: Monat" class="flex-1 {{ $input }}">
                        <option value="">Monat</option>
                        @foreach($months as $i => $month)
                            <option value="{{ sprintf('%02d', $i + 1) }}">{{ $month }}</option>
                        @endforeach
                    </select>
                    @if($key === 'billing_period_end')
                        <label class="inline-flex items-center w-full">
                            <input type="checkbox" x-model="{{ $state }}.previous" class="rounded text-blue-600 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600">
                            <span class="ml-2 text-xs text-gray-500 dark:text-gray-400">des Vorjahres</span>
                        </label>
                    @endif
                @elseif($condition['type'] === 'money')
                    <span class="text-sm text-gray-500 dark:text-gray-400">CHF</span>
                    <input type="number" min="0" step="0.01" x-model="{{ $state }}.amount" aria-label="{{ $condition['label'] }}: Betrag in CHF" class="flex-1 {{ $input }}">
                @endif
            </div>
            @if($condition['type'] === 'monthday')
                <p x-show="!{{ $state }}.free && !!{{ $state }}.day !== !!{{ $state }}.month" x-cloak class="text-xs text-amber-600 dark:text-amber-400 mt-1">Tag und Monat wählen.</p>
            @endif
            @endif

            <input type="text" x-show="{{ $state }}.free" x-model="{{ $state }}.text" maxlength="2000" aria-label="{{ $condition['label'] }}" class="w-full {{ $input }}">

            @if($showStandard && $standards[$key] !== '')
                <p class="text-xs text-gray-400 mt-1" x-show="conditionValue('{{ $key }}') !== standards['{{ $key }}']">
                    Standard: {{ \App\Services\ContractConditions::format($key, $standards[$key]) }}
                    <button type="button" @click="useStandard('{{ $key }}')" class="ml-1 text-blue-600 dark:text-blue-400 hover:underline">übernehmen</button>
                </p>
            @endif
        </div>
    @endforeach
</div>
