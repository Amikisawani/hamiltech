<div class="space-y-2" x-data="richEditor({{ \Illuminate\Support\Js::from($value ?? '') }})">
    <p class="text-sm">{{ $label ?? 'Contenu' }}</p>
    <div class="flex flex-wrap gap-1 rounded-t-lg border border-white/10 bg-[#161b20] p-2">
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="exec('bold')"><strong>B</strong></button>
        <button class="rounded px-2 py-1 text-sm italic hover:bg-white/10" type="button" @click="exec('italic')">I</button>
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="heading('h2')">H2</button>
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="heading('h3')">H3</button>
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="exec('insertUnorderedList')">Liste</button>
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="heading('blockquote')">Citation</button>
        <button class="rounded px-2 py-1 text-sm hover:bg-white/10" type="button" @click="link()">Lien</button>
    </div>
    <div
        class="rich-editor min-h-48 rounded-b-lg border border-t-0 border-white/10 bg-[#161b20] px-3 py-3 text-sm leading-relaxed"
        contenteditable="true"
        x-ref="editor"
        x-init="$refs.editor.innerHTML = html"
        @input="sync()"
        @blur="sync()"
    ></div>
    <input type="hidden" name="{{ $name ?? 'content' }}" x-model="html">
    <p class="text-xs text-white/40">Titres, listes, liens et mise en forme. Le HTML dangereux est retiré à l’enregistrement.</p>
</div>
