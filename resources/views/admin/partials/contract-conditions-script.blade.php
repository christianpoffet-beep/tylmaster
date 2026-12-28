{{-- Alpine components for the conditions, the other Vertragswerte and the «Platzhalter einfügen» menu --}}
@once
@php
    $conditionItems = collect(\App\Services\ContractConditions::FIELDS)
        ->map(fn ($c, $key) => ['label' => $c['label'], 'token' => '{' . $key . '}', 'hint' => 'Aus den Konditionen'])->values();
    $automaticItems = collect(\App\Services\ContractPlaceholders::AUTOMATIC)
        ->map(fn ($hint, $key) => ['label' => \App\Services\ContractPlaceholders::LABELS[$key] ?? $key, 'token' => '{' . $key . '}', 'hint' => $hint])->values();
    $formItems = [
        ['label' => 'Wort in Einzahl | Mehrzahl', 'token' => '{haftet|haften}', 'hint' => 'Linkes Wort bei einer Person, rechtes bei mehreren'],
        ['label' => 'Text nur bei mehreren Personen', 'token' => '[[MEHRERE: …]]', 'hint' => 'Erscheint nur, wenn mehrere Personen unterschreiben'],
        ['label' => 'Text nur bei einer Person', 'token' => '[[EINE: …]]', 'hint' => 'Erscheint nur, wenn eine Person unterschreibt'],
    ];
@endphp
<script>
const contractConditionTypes = @json(collect(\App\Services\ContractConditions::FIELDS)->map(fn ($c) => $c['type']));
const contractConditionStandards = @json(\App\Services\ContractConditions::defaults());
const contractAutomaticPlaceholders = @json(array_keys(\App\Services\ContractPlaceholders::AUTOMATIC));
const contractIrregularVerbPairs = @json(\App\Services\ContractPlaceholders::IRREGULAR_VERB_PAIRS);
const contractPlaceholderItems = @json($conditionItems->concat($automaticItems)->concat($formItems));
let contractOwnPlaceholders = [];

/** Mirrors ContractConditions: the stored form of a value, taken apart for the fields. */
function parseContractCondition(type, value) {
    value = String(value ?? '');
    const state = { free: type === 'text', text: '', count: '', unit: 'W', day: '', month: '', previous: false, amount: '' };
    let m;
    if (value === '') return state;
    if (type === 'duration' && (m = value.match(/^P([1-9]\d{0,2})([DWM])$/))) return { ...state, count: m[1], unit: m[2] };
    if (type === 'monthday' && (m = value.match(/^--(\d{2})-(\d{2})(\/prev)?$/))) return { ...state, month: m[1], day: m[2], previous: !!m[3] };
    if (type === 'money' && (m = value.match(/^CHF:(\d{1,9}(?:\.\d{1,2})?)$/))) return { ...state, amount: m[1] };
    return { ...state, free: true, text: value };
}

function buildContractCondition(type, state) {
    if (state.free) return state.text.trim();
    if (type === 'duration') return state.count ? `P${parseInt(state.count, 10)}${state.unit}` : '';
    if (type === 'monthday') return state.day && state.month ? `--${state.month}-${state.day}${state.previous ? '/prev' : ''}` : '';
    if (type === 'money') return state.amount !== '' && state.amount !== null ? `CHF:${state.amount}` : '';
    return '';
}

/** A row that is there but empty was cleared on purpose and stays empty. */
function contractConditionFields(rows, prefill) {
    const stored = Object.fromEntries((rows || []).map(r => [r.key, r.value]));
    const conditions = {};
    for (const [key, type] of Object.entries(contractConditionTypes)) {
        conditions[key] = parseContractCondition(type, stored[key] ?? (prefill ? contractConditionStandards[key] : ''));
    }

    return {
        conditions,
        standards: contractConditionStandards,
        conditionValue(key) {
            return buildContractCondition(contractConditionTypes[key], this.conditions[key]);
        },
        useStandard(key) {
            this.conditions[key] = parseContractCondition(contractConditionTypes[key], this.standards[key]);
        },
    };
}

/** Mirrors ContractPlaceholders::verbPair(): {erhält_erhalten} needs no value. */
function isContractVerbPair(name) {
    if (contractIrregularVerbPairs.includes(name)) return true;
    const m = name.match(/^(\p{L}+)_(\p{L}+)$/u);
    if (!m || !m[2].endsWith('n')) return false;
    const fold = (s) => s.replace(/ä/g, 'a').replace(/ö/g, 'o').replace(/ü/g, 'u');
    const [a, b] = [fold(m[1]), fold(m[2])];
    let common = 0;
    while (common < Math.min(a.length, b.length) && a[common] === b[common]) common++;
    return common >= 3;
}

function contractPlaceholderValues(initial, prefill) {
    const isCondition = (key) => Object.hasOwn(contractConditionTypes, key);
    // An empty row only stays while a text uses its placeholder
    const normalize = (r) => ({ key: r?.key ?? '', value: r?.value ?? '', auto: !(r?.value) });
    const own = (rows) => (rows || []).filter(r => !isCondition(r.key)).map(normalize);

    return {
        ...contractConditionFields(initial, prefill),
        rows: own(initial),
        copied: null,
        scanTimer: null,
        init() {
            const form = this.$root.closest('form');
            ['input', 'click'].forEach(event => form?.addEventListener(event, () => this.scheduleScan()));
            this.scheduleScan();
        },
        scheduleScan() {
            clearTimeout(this.scanTimer);
            this.scanTimer = setTimeout(() => this.scan(), 300);
        },
        /** One row for every placeholder in the texts that nothing else fills. */
        scan() {
            const form = this.$root.closest('form');
            if (!form) return;
            const used = new Set();
            form.querySelectorAll('textarea, input[type="text"]').forEach(el => {
                if (this.$root.contains(el)) return;
                for (const m of el.value.matchAll(/\{(\p{L}[\p{L}\p{N}_]*)\}/gu)) {
                    const key = m[1].toLowerCase();
                    if (!isCondition(key) && !contractAutomaticPlaceholders.includes(key) && !isContractVerbPair(key)) used.add(key);
                }
            });
            const nameOf = (r) => r.key.trim().replace(/^\{|\}$/g, '').replace(/[\s-]+/g, '_').toLowerCase();
            const kept = this.rows.filter(r => !r.auto || r.value.trim() !== '' || used.has(nameOf(r)));
            const known = new Set(kept.map(nameOf));
            const added = [...used].filter(key => !known.has(key)).map(key => ({ key, value: '', auto: true }));
            if (added.length || kept.length !== this.rows.length) this.rows = kept.concat(added);
            contractOwnPlaceholders = this.rows.map(nameOf).filter(Boolean);
        },
        add() {
            this.rows.push({ key: '', value: '', auto: false });
        },
        remove(index) {
            this.rows.splice(index, 1);
        },
        /** Applying a contract template: its values, and the standard for every condition it leaves open. */
        setRows(rows) {
            const values = Object.fromEntries((rows || []).map(r => [r.key, r.value]));
            for (const [key, type] of Object.entries(contractConditionTypes)) {
                this.conditions[key] = parseContractCondition(type, values[key] || this.standards[key]);
            }
            const others = own(rows);
            if (others.length) this.rows = others;
            this.scheduleScan();
        },
        copy(text) {
            navigator.clipboard?.writeText(text);
            this.copied = text;
            setTimeout(() => { if (this.copied === text) this.copied = null; }, 1500);
        },
    };
}

// A textarea nobody has clicked into yet has no meaningful cursor
const contractVisitedFields = new WeakSet();
document.addEventListener('focusin', (e) => contractVisitedFields.add(e.target));

function contractPlaceholderMenu() {
    return {
        open: false,
        query: '',
        own: [],
        toggle() {
            this.open = !this.open;
            if (!this.open) return;
            this.query = '';
            this.own = [...contractOwnPlaceholders];
            this.$nextTick(() => this.$refs.search.focus());
        },
        get items() {
            return this.own.map(key => ({ label: key, token: `{${key}}`, hint: 'Eigener Platzhalter' })).concat(contractPlaceholderItems);
        },
        get matches() {
            const words = this.query.toLowerCase().split(/\s+/).filter(Boolean);
            return this.items.filter(i => words.every(w => `${i.label} ${i.token}`.toLowerCase().includes(w)));
        },
        get newToken() {
            const key = this.query.trim().replace(/^\{|\}$/g, '').replace(/[\s-]+/g, '_').toLowerCase();
            if (!/^\p{L}[\p{L}\p{N}_]*$/u.test(key)) return '';
            const token = `{${key}}`;
            return this.items.some(i => i.token === token) ? '' : token;
        },
        pickFirst() {
            const token = this.matches[0]?.token || this.newToken;
            if (token) this.insert(token);
        },
        insert(token) {
            const field = this.$root.parentElement.querySelector('textarea');
            const end = field.value.length;
            const visited = contractVisitedFields.has(field);
            field.setRangeText(token, visited ? field.selectionStart : end, visited ? field.selectionEnd : end, 'end');
            field.dispatchEvent(new Event('input', { bubbles: true }));
            this.open = false;
            field.focus();
        },
    };
}
</script>
@endonce
