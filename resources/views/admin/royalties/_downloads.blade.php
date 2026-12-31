{{--
    All statements as one ZIP. The browser fetches the files one by one and packs
    them itself: made in a single request, 28 PDFs take longer than the server allows.
    Parameters: $statement, $downloads (list of [name, pdf, details, csv])
--}}
<div x-data="statementDownloads(@js($downloads), @js($zipName))" class="text-xs text-gray-700 dark:text-gray-300">
    <div class="flex flex-wrap items-center gap-3">
        @foreach(['details' => 'Detailliertes PDF', 'pdf' => 'Einfaches PDF', 'csv' => 'CSV-Liste'] as $kind => $label)
            <label class="inline-flex items-center gap-1.5">
                <input type="checkbox" value="{{ $kind }}" x-model="kinds" :disabled="busy" class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                {{ $label }}
            </label>
        @endforeach
        <button type="button" @click="download()" :disabled="busy || kinds.length === 0"
                class="px-3 py-1.5 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-200 text-xs rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-60"
                x-text="busy ? `${done} von ${total} Dateien …` : 'Alle herunterladen (ZIP)'">Alle herunterladen (ZIP)</button>
    </div>
    <p x-show="error" x-cloak x-text="error" class="mt-1 text-red-600 dark:text-red-400"></p>
</div>

<script>
function statementDownloads(parties, zipName) {
    return {
        kinds: ['details'],
        busy: false,
        done: 0,
        total: 0,
        error: '',

        async download() {
            const jobs = parties.flatMap(party => ['details', 'pdf', 'csv'].filter(kind => this.kinds.includes(kind)).map(kind => ({ name: party.name, url: party[kind] })));
            this.busy = true;
            this.error = '';
            this.done = 0;
            this.total = jobs.length;
            const files = [];
            const failed = [];
            for (const job of jobs) {
                try {
                    files.push(await this.fetchFile(job.url));
                } catch (e) {
                    failed.push(`${job.name} (${e.message})`);
                }
                this.done++;
            }
            if (files.length) {
                const link = document.createElement('a');
                link.href = URL.createObjectURL(await statementZip(files));
                link.download = zipName;
                link.click();
                setTimeout(() => URL.revokeObjectURL(link.href), 60000);
            }
            if (failed.length) this.error = `Im ZIP fehlen: ${failed.join('; ')}`;
            this.busy = false;
        },

        /** A file only; an error of the server gets one more try, a message of the app does not */
        async fetchFile(url, retried = false) {
            let response = null;
            try {
                response = await fetch(url, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
            } catch (e) {
                // no connection: handled like an error of the server
            }
            const name = response?.ok ? (response.headers.get('Content-Disposition') || '').match(/filename="?([^";]+)"?/)?.[1] : null;
            if (name) return { name, data: new Uint8Array(await response.arrayBuffer()) };
            if ((!response || response.status >= 500) && !retried) return this.fetchFile(url, true);
            const data = response ? await response.json().catch(() => ({})) : {};
            throw new Error(data.message || (response ? `Fehler ${response.status}` : 'keine Verbindung'));
        },
    };
}

/** Packs files ({name, data}) into a ZIP; CSV compressed where the browser can, PDFs are already */
async function statementZip(files) {
    const table = Array.from({ length: 256 }, (_, n) => {
        for (let k = 0; k < 8; k++) n = n & 1 ? 0xEDB88320 ^ (n >>> 1) : n >>> 1;
        return n >>> 0;
    });
    const crc32 = data => {
        let crc = 0xFFFFFFFF;
        for (let i = 0; i < data.length; i++) crc = table[(crc ^ data[i]) & 0xFF] ^ (crc >>> 8);
        return (crc ^ 0xFFFFFFFF) >>> 0;
    };
    // [value, bytes] pairs, little-endian
    const record = fields => {
        const bytes = [];
        fields.forEach(([value, size]) => { for (let i = 0; i < size; i++) bytes.push(Math.floor(value / 2 ** (8 * i)) & 0xFF); });
        return new Uint8Array(bytes);
    };
    const now = new Date();
    const time = (now.getHours() << 11) | (now.getMinutes() << 5) | (now.getSeconds() >> 1);
    const day = ((now.getFullYear() - 1980) << 9) | ((now.getMonth() + 1) << 5) | now.getDate();

    const used = new Set();
    const parts = [];
    const directory = [];
    let offset = 0;
    for (const file of files) {
        // Two parties of the same name
        let name = file.name;
        for (let i = 2; used.has(name); i++) name = file.name.replace(/(\.\w+)$/, `-${i}$1`);
        used.add(name);

        let body = file.data;
        let method = 0;
        if (name.endsWith('.csv') && 'CompressionStream' in globalThis) {
            try {
                body = new Uint8Array(await new Response(new Blob([file.data]).stream().pipeThrough(new CompressionStream('deflate-raw'))).arrayBuffer());
                method = 8;
            } catch (e) {
                body = file.data; // stored as it is
            }
        }
        const label = new TextEncoder().encode(name);
        // version, flags (UTF-8 names), method, time, date, CRC, sizes, name length, extra length
        const common = [[20, 2], [0x0800, 2], [method, 2], [time, 2], [day, 2], [crc32(file.data), 4], [body.length, 4], [file.data.length, 4], [label.length, 2], [0, 2]];
        const local = record([[0x04034B50, 4], ...common]);
        parts.push(local, label, body);
        directory.push(record([[0x02014B50, 4], [20, 2], ...common, [0, 2], [0, 2], [0, 2], [0, 4], [offset, 4]]), label);
        offset += local.length + label.length + body.length;
    }
    const size = directory.reduce((sum, part) => sum + part.length, 0);
    const end = record([[0x06054B50, 4], [0, 2], [0, 2], [files.length, 2], [files.length, 2], [size, 4], [offset, 4], [0, 2]]);

    return new Blob([...parts, ...directory, end], { type: 'application/zip' });
}
</script>
