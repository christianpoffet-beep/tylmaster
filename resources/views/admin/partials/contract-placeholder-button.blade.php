{{--
    «Platzhalter einfügen» for the textarea in the same parent element: puts
    the chosen placeholder where the cursor is. Needs
    contract-conditions-script on the page.
--}}
<div class="relative flex justify-end mb-1" x-data="contractPlaceholderMenu()" @click.outside="open = false" @keydown.escape.stop="open = false">
    <button type="button" @click="toggle()" class="text-xs text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300">{ } Platzhalter einfügen</button>
    <div x-show="open" x-cloak class="absolute right-0 top-full z-20 mt-1 w-80 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-lg">
        <div class="p-2 border-b border-gray-200 dark:border-gray-700">
            <input type="search" x-ref="search" x-model="query" data-placeholder-search @keydown.enter.prevent="pickFirst()" placeholder="Suchen oder neuen Namen eingeben" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>
        <div class="max-h-64 overflow-y-auto py-1">
            <template x-for="item in matches" :key="item.token">
                <button type="button" @click="insert(item.token)" :title="item.hint" class="block w-full px-3 py-1.5 text-left hover:bg-gray-50 dark:hover:bg-gray-700">
                    <span class="block text-sm text-gray-700 dark:text-gray-200" x-text="item.label"></span>
                    <span class="block text-xs font-mono text-gray-400" x-text="item.token"></span>
                </button>
            </template>
            <button type="button" x-show="newToken" @click="insert(newToken)" class="block w-full px-3 py-1.5 text-left text-sm text-blue-600 dark:text-blue-400 hover:bg-gray-50 dark:hover:bg-gray-700">
                Neu: <span class="font-mono" x-text="newToken"></span>
            </button>
        </div>
    </div>
</div>
