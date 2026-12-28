@extends('admin.layouts.app')

@section('title', $release->title)

@section('content')
<div class="max-w-4xl">
    {{-- Header --}}
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
        <div class="flex justify-between items-start mb-6">
            <div class="flex gap-4">
                @if($release->cover_image_path)
                    <img src="{{ Storage::disk('public')->url($release->cover_image_path) }}" alt="Cover" class="w-32 h-32 object-cover rounded-lg shadow-sm flex-shrink-0">
                @endif
                <div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $release->title }}</h2>
                    @php
                        $productTypes = is_array($release->product_type) ? $release->product_type : ($release->product_type ? [$release->product_type] : []);
                    @endphp
                    @if(count($productTypes))
                        <div class="mt-2 flex flex-wrap gap-1">
                            @foreach($productTypes as $pt)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300">{{ $pt }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if($release->label)
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $release->label }}</p>
                    @endif
                </div>
            </div>
            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ route('admin.contracts.create', array_filter(['release' => $release->id, 'template' => \App\Models\ContractTemplate::labelStandard()?->id])) }}" class="px-4 py-2 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200 text-sm rounded-lg border border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 whitespace-nowrap">Vertrag erstellen</a>
                <a href="{{ route('admin.releases.edit', $release) }}" class="px-4 py-2 bg-blue-600 dark:bg-blue-700 text-white text-sm rounded-lg hover:bg-blue-700 dark:hover:bg-blue-600">Bearbeiten</a>
                <form method="POST" action="{{ route('admin.releases.destroy', $release) }}" onsubmit="return confirm('Produkt wirklich löschen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 bg-red-600 dark:bg-red-700 text-white text-sm rounded-lg hover:bg-red-700 dark:hover:bg-red-600">Löschen</button>
                </form>
            </div>
        </div>

        {{-- Metadata --}}
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
            @if($release->title_language)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sprache des Titels</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 uppercase">{{ $release->title_language }}</dd>
                </div>
            @endif
            @php $mainArtists = $release->organizations->where('type', 'band'); @endphp
            @if($mainArtists->count() || $release->main_artist)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Hauptkünstler</dt>
                    <dd class="mt-1 flex flex-wrap gap-1.5 text-sm text-gray-900 dark:text-gray-100">
                        @forelse($mainArtists as $band)
                            <a href="{{ route('admin.organizations.show', $band) }}" class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 hover:bg-purple-200 dark:hover:bg-purple-900">{{ $band->primary_name }}</a>
                        @empty
                            {{-- typed before main artists were organizations --}}
                            <span>{{ $release->main_artist }}</span>
                        @endforelse
                    </dd>
                </div>
            @endif
            @php
                $trackBands = $release->tracks->flatMap(fn($t) => $t->organizations->where('type', 'band'))->unique('id');
            @endphp
            @if($trackBands->count())
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $trackBands->count() === 1 ? 'Band' : 'Bands' }}</dt>
                    <dd class="mt-1 flex flex-wrap gap-1.5">
                        @foreach($trackBands as $band)
                            <a href="{{ route('admin.organizations.show', $band) }}" class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 hover:bg-purple-200 dark:hover:bg-purple-900">{{ $band->primary_name }}</a>
                        @endforeach
                    </dd>
                </div>
            @endif
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">EAN / UPC</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-mono">{{ $release->ean_upc ?? $release->upc ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Katalognummer</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $release->catalog_number ?? '-' }}</dd>
            </div>
            <div>
                @php $labels = $release->organizations->where('type', 'label'); @endphp
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Label</dt>
                <dd class="mt-1 flex flex-wrap gap-1.5 text-sm text-gray-900 dark:text-gray-100">
                    @forelse($labels as $labelOrg)
                        <a href="{{ route('admin.organizations.show', $labelOrg) }}" class="inline-flex items-center px-2.5 py-0.5 rounded text-xs font-medium bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-900">{{ $labelOrg->primary_name }}</a>
                    @empty
                        <span>{{ $release->label_name ?: '-' }}</span>
                    @endforelse
                </dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Release-Datum</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $release->release_date ? $release->release_date->format('d.m.Y') : '-' }}</dd>
            </div>
            <div class="sm:col-span-2">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Territory</dt>
                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $release->territory_display ?? '-' }}</dd>
            </div>
            @if($release->release_info)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Release Info</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $release->release_info }}</dd>
                </div>
            @endif
            @if($release->release_info_internal)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Release Info (intern)</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $release->release_info_internal }}</dd>
                </div>
            @endif
            @if($release->description)
                <div class="sm:col-span-2">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Beschreibung</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 whitespace-pre-line">{{ $release->description }}</dd>
                </div>
            @endif
            @if($release->width || $release->height || $release->depth || $release->weight)
                <div class="sm:col-span-2 pt-2 border-t border-gray-100 dark:border-gray-700">
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Grösse / Gewicht</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                        @if($release->width || $release->height || $release->depth)
                            {{ $release->width ?? '-' }} x {{ $release->height ?? '-' }} x {{ $release->depth ?? '-' }} cm
                        @endif
                        @if($release->weight)
                            &middot; {{ $release->weight }} g
                        @endif
                    </dd>
                </div>
            @endif
            @if($release->price)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Preis</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100 font-medium">{{ $release->currency ?? 'CHF' }} {{ number_format($release->price, 2) }}</dd>
                </div>
            @endif
            @if($release->stock !== null)
                <div>
                    <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Anzahl an Lager</dt>
                    <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $release->stock }}</dd>
                </div>
            @endif
        </dl>
    </div>

    {{-- Artworks --}}
    @if(isset($release->artworks) && $release->artworks->count())
        <x-admin.collapsible-card title="Artworks" :count="$release->artworks->count()" class="mt-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @foreach($release->artworks as $artwork)
                    <a href="{{ route('admin.artworks.show', $artwork) }}" class="flex gap-3 p-3 rounded-lg border border-gray-200 dark:border-gray-700 hover:border-blue-300 dark:hover:border-blue-600 transition-colors group">
                        <div class="w-20 h-20 flex-shrink-0 rounded-lg overflow-hidden bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                            @php
                                $hasImage = $artwork->images->isNotEmpty();
                                $hasLogo = $artwork->logos->first()?->file_path;
                            @endphp
                            @if($hasImage || $hasLogo)
                                <img src="{{ route('admin.artworks.thumbnail', $artwork) }}" alt="{{ $artwork->title }}" class="w-full h-full {{ $hasImage ? 'object-cover' : 'object-contain p-1' }}">
                            @else
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-medium text-gray-900 dark:text-gray-100 group-hover:text-blue-600 dark:group-hover:text-blue-400 truncate">{{ $artwork->title }}</span>
                                @if($artwork->pivot->is_primary)
                                    <span class="text-yellow-500 flex-shrink-0" title="Haupt-Artwork">&#9733;</span>
                                @endif
                            </div>
                            @if($artwork->credits->count())
                                <div class="mt-1.5 space-y-0.5 text-xs text-gray-500 dark:text-gray-400">
                                    @foreach($artwork->credits->groupBy('role') as $role => $credits)
                                        <div><span class="font-medium text-gray-600 dark:text-gray-300">{{ ['photographer' => 'Foto', 'artwork_by' => 'Artwork', 'logo_by' => 'Logo', 'design_by' => 'Design'][$role] ?? ucfirst($role) }}:</span> {{ $credits->pluck('display_name')->join(', ') }}</div>
                                    @endforeach
                                </div>
                            @endif
                            @if($artwork->logos->count())
                                <div class="mt-1.5 flex flex-wrap gap-1.5">
                                    @foreach($artwork->logos as $logo)
                                        <img src="/storage/{{ $logo->file_path }}" alt="{{ $logo->original_name }}" class="h-8 w-auto rounded bg-gray-100 dark:bg-gray-700 object-contain p-0.5" title="{{ $logo->comment ?? $logo->original_name }}">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Tracklist: plays as an album in the global player, from the first song or any other --}}
    @php
        $album = $release->playerQueue();
        $queuePosition = collect($album['items'])->pluck('trackId')->flip();
        $withoutAudio = $release->tracks->count() - count($album['items']);
    @endphp
    @include('admin.royalties._usage-card', ['subject' => $release])

    <div x-data="{ album: @js($album) }">
    <x-admin.collapsible-card title="Tracklist" :count="$release->tracks->count()" class="mt-6">
        @if(count($album['items']))
            <x-slot:actions>
                <button type="button"
                        @click="$store.player.isCurrent(album.id) ? $store.player.toggle() : $store.player.playQueue(album, 0)"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium transition"
                        title="{{ $withoutAudio ? count($album['items']) . ' von ' . $release->tracks->count() . ' Tracks haben eine Audiodatei' : 'Alle Tracks nacheinander abspielen' }}">
                    <svg x-show="!($store.player.isCurrent(album.id) && $store.player.playing)" class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                    <svg x-show="$store.player.isCurrent(album.id) && $store.player.playing" x-cloak class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                    <span x-text="$store.player.isCurrent(album.id) ? ($store.player.playing ? 'Pause' : 'Weiter abspielen') : 'Album abspielen'">Album abspielen</span>
                </button>
            </x-slot:actions>
        @endif
        @if($release->tracks->count())
            @php $hasRoles = $release->tracks->contains(fn($t) => $t->pivot->role && $t->pivot->role !== 'main'); @endphp
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200 dark:border-gray-700">
                            <th class="py-2 pr-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase w-12">#</th>
                            <th class="py-2 px-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Titel</th>
                            <th class="py-2 px-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">ISRC</th>
                            <th class="py-2 px-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Dauer</th>
                            @if($hasRoles)
                                <th class="py-2 px-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Rolle</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700/50">
                        @foreach($release->tracks->sortBy(['pivot.disc_number', 'pivot.track_number']) as $track)
                            @php $position = $queuePosition[$track->id] ?? null; @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50"
                                @if($position !== null) :class="$store.player.isCurrent(album.id, {{ $position }}) && 'bg-blue-50/70 dark:bg-blue-900/20'" @endif>
                                <td class="py-2 pr-3 text-sm text-gray-400 dark:text-gray-500 font-mono text-right">
                                    {{ $track->pivot->track_number ?? $loop->iteration }}
                                </td>
                                <td class="py-2 px-3 text-sm">
                                    <div class="flex items-center gap-2">
                                        @if($position !== null)
                                            {{-- Starts the album here; on the song that is playing, pauses and continues --}}
                                            <button type="button"
                                                    @click="$store.player.playQueue(album, {{ $position }})"
                                                    :title="$store.player.isCurrent(album.id, {{ $position }}) && $store.player.playing ? 'Pause' : 'Album ab hier abspielen'"
                                                    class="w-6 h-6 flex items-center justify-center rounded-full bg-blue-600 dark:bg-blue-700 hover:bg-blue-700 dark:hover:bg-blue-600 text-white transition flex-shrink-0"
                                                    :class="$store.player.isCurrent(album.id, {{ $position }}) && 'ring-2 ring-blue-300 dark:ring-blue-500'">
                                                <svg x-show="!($store.player.isCurrent(album.id, {{ $position }}) && $store.player.playing)" class="w-3 h-3 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                                <svg x-show="$store.player.isCurrent(album.id, {{ $position }}) && $store.player.playing" x-cloak class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24"><path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z"/></svg>
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.tracks.show', $track) }}" class="font-medium text-gray-900 dark:text-gray-100 hover:text-blue-600 dark:hover:text-blue-400">
                                            {{ $track->title }}
                                            @if($track->version)
                                                <span class="text-gray-400 dark:text-gray-500 font-normal">({{ $track->version }})</span>
                                            @endif
                                        </a>
                                    </div>
                                </td>
                                <td class="py-2 px-3 text-sm text-gray-500 dark:text-gray-400 font-mono">{{ $track->isrc ?? '-' }}</td>
                                <td class="py-2 px-3 text-sm text-gray-500 dark:text-gray-400">{{ $track->formatted_duration ?? '-' }}</td>
                                @if($hasRoles)
                                    <td class="py-2 px-3 text-sm text-gray-500 dark:text-gray-400">
                                        @if($track->pivot->role && $track->pivot->role !== 'main')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">{{ ucfirst($track->pivot->role) }}</span>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-gray-500 dark:text-gray-400">Keine Tracks zugewiesen.</p>
        @endif
    </x-admin.collapsible-card>
    </div>

    {{-- Band --}}
    @php $bands = $release->organizations->where('type', 'band'); @endphp
    @if($bands->count())
        <x-admin.collapsible-card title="Band" :count="$bands->count()" class="mt-6">
            <div class="flex flex-wrap gap-2">
                @foreach($bands as $band)
                    <a href="{{ route('admin.organizations.show', $band) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-purple-100 dark:bg-purple-900/50 text-purple-700 dark:text-purple-300 hover:bg-purple-200 dark:hover:bg-purple-800/50">{{ $band->primary_name }}</a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Credits (Release + aggregiert aus Tracks) --}}
    @php
        $roleLabels = collect(\App\Models\Setting::creditRoles())->flatMap(fn($roles) => $roles)->toArray();

        // Track-Credits sammeln (nur solche, die nicht bereits auf Release-Ebene existieren)
        $releaseContactKeys = $release->contacts->map(fn($c) => $c->id . '-' . $c->pivot->role)->toArray();
        $trackCredits = collect();
        foreach ($release->tracks as $track) {
            foreach ($track->contacts as $contact) {
                $key = $contact->id . '-' . $contact->pivot->role;
                if (!in_array($key, $releaseContactKeys) && !$trackCredits->has($key)) {
                    $trackCredits->put($key, (object)[
                        'contact' => $contact,
                        'role' => $contact->pivot->role,
                        'instrument' => $contact->pivot->instrument,
                        'tracks' => collect([$track->display_title]),
                    ]);
                } elseif ($trackCredits->has($key)) {
                    $trackCredits->get($key)->tracks->push($track->display_title);
                }
            }
        }

        $totalCredits = $release->contacts->count() + $trackCredits->count();
    @endphp
    @if($totalCredits > 0)
        <x-admin.collapsible-card title="Credits" :count="$totalCredits" class="mt-6">
            <div class="space-y-2">
                {{-- Release-Credits --}}
                @foreach($release->contacts as $contact)
                    <div class="flex items-center justify-between py-1">
                        <a href="{{ route('admin.contacts.show', $contact) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">{{ $contact->full_name }}</a>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xs px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">{{ $roleLabels[$contact->pivot->role] ?? $contact->pivot->role }}</span>
                            @if($contact->pivot->instrument)
                                <span class="text-xs px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300">{{ $contact->pivot->instrument }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Track-Credits --}}
                @if($trackCredits->count())
                    @if($release->contacts->count())
                        <div class="pt-2 mt-2 border-t border-gray-100 dark:border-gray-700">
                            <p class="text-xs font-medium text-gray-400 dark:text-gray-500 mb-2">Aus Tracks</p>
                        </div>
                    @endif
                    @foreach($trackCredits as $tc)
                        <div class="flex items-center justify-between py-1">
                            <div class="flex items-center gap-2 min-w-0">
                                <a href="{{ route('admin.contacts.show', $tc->contact) }}" class="text-sm text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">{{ $tc->contact->full_name }}</a>
                                <span class="text-xs text-gray-400 dark:text-gray-500 truncate" title="{{ $tc->tracks->join(', ') }}">({{ $tc->tracks->join(', ') }})</span>
                            </div>
                            <div class="flex items-center gap-1.5 flex-shrink-0">
                                <span class="text-xs px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300">{{ $roleLabels[$tc->role] ?? $tc->role }}</span>
                                @if($tc->instrument)
                                    <span class="text-xs px-2 py-0.5 rounded bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300">{{ $tc->instrument }}</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Label (Release + aus Tracks) --}}
    @php
        $releaseLabels = $release->organizations->where('type', 'label');
        $releaseLabelIds = $releaseLabels->pluck('id')->toArray();
        $trackLabels = collect();
        foreach ($release->tracks as $track) {
            foreach ($track->organizations->where('type', 'label') as $org) {
                if (!in_array($org->id, $releaseLabelIds) && !$trackLabels->contains('id', $org->id)) {
                    $trackLabels->push($org);
                }
            }
        }
        $allLabelsCount = $releaseLabels->count() + $trackLabels->count();
    @endphp
    @if($allLabelsCount)
        <x-admin.collapsible-card title="Label" :count="$allLabelsCount" class="mt-6">
            <div class="flex flex-wrap gap-2">
                @foreach($releaseLabels as $labelOrg)
                    <a href="{{ route('admin.organizations.show', $labelOrg) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 dark:bg-blue-900/50 text-blue-700 dark:text-blue-300 hover:bg-blue-200 dark:hover:bg-blue-800/50">{{ $labelOrg->primary_name }}</a>
                @endforeach
                @foreach($trackLabels as $labelOrg)
                    <a href="{{ route('admin.organizations.show', $labelOrg) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 hover:bg-blue-100 dark:hover:bg-blue-800/40 border border-blue-200 dark:border-blue-800" title="Aus Track">
                        {{ $labelOrg->primary_name }}
                        <span class="text-xs opacity-60">Track</span>
                    </a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Publisher (Release + aus Tracks) --}}
    @php
        $releasePublishers = $release->organizations->where('type', 'publishing');
        $releasePublisherIds = $releasePublishers->pluck('id')->toArray();
        $trackPublishers = collect();
        foreach ($release->tracks as $track) {
            foreach ($track->organizations->where('type', 'publishing') as $org) {
                if (!in_array($org->id, $releasePublisherIds) && !$trackPublishers->contains('id', $org->id)) {
                    $trackPublishers->push($org);
                }
            }
        }
        $allPublishersCount = $releasePublishers->count() + $trackPublishers->count();
    @endphp
    @if($allPublishersCount)
        <x-admin.collapsible-card title="Publisher" :count="$allPublishersCount" class="mt-6">
            <div class="flex flex-wrap gap-2">
                @foreach($releasePublishers as $publisher)
                    <a href="{{ route('admin.organizations.show', $publisher) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 hover:bg-indigo-200 dark:hover:bg-indigo-800/50">{{ $publisher->primary_name }}</a>
                @endforeach
                @foreach($trackPublishers as $publisher)
                    <a href="{{ route('admin.organizations.show', $publisher) }}" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-sm bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 hover:bg-indigo-100 dark:hover:bg-indigo-800/40 border border-indigo-200 dark:border-indigo-800" title="Aus Track">
                        {{ $publisher->primary_name }}
                        <span class="text-xs opacity-60">Track</span>
                    </a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Projekte --}}
    @if($release->projects->count())
        <x-admin.collapsible-card title="Projekte" :count="$release->projects->count()" class="mt-6">
            <div class="flex flex-wrap gap-2">
                @foreach($release->projects as $project)
                    <a href="{{ route('admin.projects.show', $project) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600">{{ $project->name }}</a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    {{-- Verträge --}}
    @if($release->contracts->count())
        <x-admin.collapsible-card title="Verträge" :count="$release->contracts->count()" class="mt-6">
            <div class="flex flex-wrap gap-2">
                @foreach($release->contracts as $contract)
                    <a href="{{ route('admin.contracts.show', $contract) }}" class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600">{{ $contract->title }}</a>
                @endforeach
            </div>
        </x-admin.collapsible-card>
    @endif

    <div class="mt-4">
        <a href="{{ route('admin.releases.index') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">&larr; Zurück zur Übersicht</a>
    </div>
</div>
@endsection

