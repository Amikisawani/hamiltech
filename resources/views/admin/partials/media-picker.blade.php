@php
    $picker = [
        'name' => $name,
        'value' => (string) ($value ?? ''),
        'url' => $url ?? '',
        'listUrl' => route('admin.media.json'),
        'uploadUrl' => route('admin.media.store'),
    ];
@endphp
<div class="space-y-2" x-data="mediaPicker({{ \Illuminate\Support\Js::from($picker) }})">
    <p class="text-sm">{{ $label }}</p>
    <input type="hidden" :name="name" x-model="id">
    <div class="flex items-center gap-3">
        <template x-if="url">
            <img :src="url" alt="" class="h-16 w-24 rounded-lg object-cover ring-1 ring-white/10">
        </template>
        <div class="flex flex-wrap gap-2">
            <button class="btn btn-ghost border-white/20 text-sm" type="button" @click="openPicker()">Choisir une image</button>
            <button class="text-sm text-white/50" type="button" x-show="id" @click="clear()">Retirer</button>
        </div>
    </div>
    <div class="fixed inset-0 z-50 flex items-end justify-center bg-black/70 p-4 sm:items-center" x-show="open" x-cloak @keydown.escape.window="open = false">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-hidden rounded-xl border border-white/10 bg-[#0e1318]" @click.outside="open = false">
            <div class="flex items-center justify-between border-b border-white/10 px-4 py-3">
                <p class="font-medium">Médiathèque</p>
                <button class="text-sm text-white/50" type="button" @click="open = false">Fermer</button>
            </div>
            <div class="flex flex-wrap items-center gap-3 border-b border-white/10 p-4">
                <input class="admin-input max-w-xs" type="search" placeholder="Rechercher…" x-model="query" @input.debounce.300ms="fetchItems()">
                <label class="btn btn-ghost border-white/20 cursor-pointer text-sm">
                    <span x-text="uploading ? 'Import…' : 'Importer'"></span>
                    <input class="sr-only" type="file" accept="image/jpeg,image/png,image/webp,image/gif" @change="upload($event)">
                </label>
            </div>
            <div class="grid max-h-[60vh] grid-cols-2 gap-3 overflow-y-auto p-4 sm:grid-cols-3">
                <p class="col-span-full text-sm text-white/50" x-show="loading">Chargement…</p>
                <p class="col-span-full text-sm text-white/50" x-show="!loading && items.length === 0">Aucun fichier.</p>
                <template x-for="item in items" :key="item.id">
                    <button class="overflow-hidden rounded-lg ring-1 ring-white/10 hover:ring-copper" type="button" @click="select(item)">
                        <img :src="item.url" :alt="item.alt || ''" class="aspect-video w-full object-cover">
                        <span class="block truncate px-2 py-1 text-left text-xs text-white/60" x-text="item.name"></span>
                    </button>
                </template>
            </div>
        </div>
    </div>
</div>
