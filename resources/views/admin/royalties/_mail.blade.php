{{-- Sending the statements by e-mail: per party an address, subject and text with placeholders, optionally a test run to one address --}}
@php
    $mailStatus = [
        \App\Models\RoyaltyStatementMail::SENT => ['versendet', 'text-green-700 dark:text-green-400'],
        \App\Models\RoyaltyStatementMail::TEST => ['Probe', 'text-gray-500 dark:text-gray-400'],
        \App\Models\RoyaltyStatementMail::FAILED => ['Fehler', 'text-red-600 dark:text-red-400'],
    ];
    $mailInput = 'rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500';
@endphp
<details class="{{ $card }} mt-6 overflow-hidden" @if(session('error') && old('subject')) open @endif>
    <summary class="px-5 py-3 cursor-pointer text-sm font-medium text-gray-900 dark:text-gray-100">
        Per E-Mail versenden
        <span class="font-normal text-gray-500 dark:text-gray-400">· {{ $recipients->filter(fn ($r) => $r->last?->status === \App\Models\RoyaltyStatementMail::SENT)->count() }} von {{ $recipients->count() }} versendet</span>
    </summary>
    <form method="POST" action="{{ route('admin.royalties.statements.mail', $statement, false) }}" class="px-5 pb-5 space-y-4"
          x-data="statementMails(@js((bool) old('test', !$final)))" @submit.prevent="send($el)">
        @csrf
        <p class="text-xs text-gray-500 dark:text-gray-400">
            Jede Partei erhält ihr PDF als Anhang, über denselben Absender wie die Kampagnen.
            @unless($final) Ein Entwurf geht nur als Probe an Dich hinaus. @endunless
        </p>

        <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-gray-700">
            <table class="w-full text-sm">
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($recipients as $recipient)
                        @php [$statusLabel, $statusClass] = $recipient->last ? $mailStatus[$recipient->last->status] : [null, null]; @endphp
                        <tr>
                            <td class="px-3 py-2 w-8">
                                <input type="checkbox" name="send[{{ $recipient->key }}]" value="1"
                                       @checked(old("send.{$recipient->key}") !== null || (!old('subject') && $recipient->email && $recipient->last?->status !== \App\Models\RoyaltyStatementMail::SENT))
                                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                            </td>
                            <td class="px-3 py-2 text-gray-900 dark:text-gray-100">{{ $recipient->name }}</td>
                            <td class="px-3 py-2">
                                <input type="email" name="email[{{ $recipient->key }}]" value="{{ old("email.{$recipient->key}", $recipient->email) }}" placeholder="keine Adresse"
                                       class="w-64 {{ $mailInput }}">
                            </td>
                            <td class="px-3 py-2 text-xs whitespace-nowrap {{ $statusClass }}">
                                @if($recipient->last)
                                    {{ $statusLabel }} {{ $recipient->last->created_at->timezone('Europe/Zurich')->format('d.m.Y H:i') }}
                                    @if($recipient->last->error) <span class="block">{{ \Illuminate\Support\Str::limit($recipient->last->error, 60) }}</span> @endif
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div>
            <label for="mail-subject" class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">Betreff</label>
            <input type="text" name="subject" id="mail-subject" value="{{ old('subject', $mailTemplate['subject']) }}" required maxlength="200" class="w-full {{ $mailInput }}">
        </div>
        <div>
            <label for="mail-body" class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 inline-flex items-center gap-1.5">
                Text
                <x-admin.info-tip>
                    Platzhalter werden pro Partei ersetzt:
                    @foreach(\App\Services\Royalties\RoyaltyStatementMailer::PLACEHOLDERS as $placeholder => $meaning)
                        <br><code>{{ $placeholder }}</code> – {{ $meaning }}
                    @endforeach
                    <br>Betreff und Text werden für die nächste Abrechnung gemerkt.
                </x-admin.info-tip>
            </label>
            <textarea name="body" id="mail-body" rows="10" required maxlength="5000" class="w-full font-mono {{ $mailInput }}">{{ old('body', $mailTemplate['body']) }}</textarea>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
            <input type="checkbox" name="detailed" value="1" @checked(old('detailed')) class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
            Detailliertes PDF (Deckblatt und Tracks, Monate, Dienste, Abotypen, Länder) statt des einfachen
        </label>
        <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
            <input type="checkbox" name="csv" value="1" @checked(old('csv')) class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
            Zusätzlich die CSV-Liste aller Meldungen
        </label>

        <div class="flex flex-wrap items-center gap-3">
            <label class="inline-flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                <input type="checkbox" name="test" value="1" x-model="test" @disabled(!$final) @checked(old('test', !$final))
                       class="rounded border-gray-300 dark:border-gray-600 text-blue-600 focus:ring-blue-500">
                Probeversand – alle Mails an:
            </label>
            @unless($final) <input type="hidden" name="test" value="1"> @endunless
            <input type="email" name="test_address" value="{{ old('test_address', auth()->user()?->email) }}" :disabled="!test" class="w-64 {{ $mailInput }}">
            @error('test_address') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
        </div>

        <button type="submit" :disabled="busy" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 disabled:opacity-60"
                x-text="busy ? `${done} von ${total} …` : (test ? 'Probe senden' : 'Abrechnungen versenden')"
                @click="if (!test && !confirm('Die Abrechnungen jetzt an die ausgewählten Parteien senden?')) $event.preventDefault()">Senden</button>
        <p x-show="message" x-cloak class="text-sm text-gray-700 dark:text-gray-300">
            <span x-text="message"></span>
            <a href="{{ route('admin.royalties.statements.show', $statement) }}" class="text-blue-600 dark:text-blue-400 hover:underline">Seite neu laden</a> für den Stand pro Partei.
        </p>
        <template x-for="error in errors"><p class="text-sm text-red-600 dark:text-red-400" x-text="error"></p></template>
    </form>
</details>

<script>
/** One request per party: all in one take longer than the server allows. Never repeated by itself, a mail may be out already. */
function statementMails(test) {
    return {
        test,
        busy: false,
        done: 0,
        total: 0,
        message: '',
        errors: [],

        async send(form) {
            if (this.busy) return;
            const keys = [...form.querySelectorAll('input[name^="send["]:checked')].map(input => input.name);
            this.errors = keys.length ? [] : ['Bitte mindestens eine Partei auswählen.'];
            this.message = '';
            if (!keys.length) return;

            const all = new FormData(form);
            this.busy = true;
            this.done = 0;
            this.total = keys.length;
            let sent = 0;
            for (const key of keys) {
                const data = new FormData();
                for (const [name, value] of all.entries()) {
                    if (!name.startsWith('send[') || name === key) data.append(name, value);
                }
                const party = form.querySelector(`input[name="${key}"]`).closest('tr').children[1].textContent.trim();
                try {
                    const response = await fetch(form.action, { method: 'POST', body: data, credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    const result = await response.json().catch(() => null);
                    if (response.ok && result) {
                        sent += result.sent;
                        this.errors.push(...result.errors);
                    } else if (response.status < 500 && result?.message) {
                        // Wrong for everyone (text, address, not set up): no use going on
                        this.errors.push(result.message);
                        break;
                    } else {
                        this.errors.push(`${party}: Der Server hat nicht richtig geantwortet (${response.status}). Bitte nach dem Neuladen prüfen, ob die Mail draussen ist.`);
                    }
                } catch (e) {
                    this.errors.push(`${party}: keine Verbindung. Bitte nach dem Neuladen prüfen, ob die Mail draussen ist.`);
                }
                this.done++;
            }
            this.message = `${sent} von ${keys.length} ${this.test ? 'Probe-Mails' : 'Abrechnungen'} gesendet.`;
            this.busy = false;
        },
    };
}
</script>
