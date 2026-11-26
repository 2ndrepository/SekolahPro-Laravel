@props(['name'])
{{-- Editor teks kaya ringan (tanpa library). Terikat ke Alpine "form.{{ $name }}". --}}
<div x-data="richEditor('{{ $name }}')" class="overflow-hidden rounded-xl bg-white ring-1 ring-inset ring-slate-200 focus-within:ring-2 focus-within:ring-emerald-500 dark:bg-white/[0.04] dark:ring-white/10">
    <div class="flex flex-wrap items-center gap-0.5 border-b border-slate-100 bg-slate-50/80 p-1.5 dark:border-white/[0.06] dark:bg-white/[0.03]">
        @foreach ([['bold', 'bold', 'Tebal'], ['italic', 'type', 'Miring'], ['underline', 'underline', 'Garis bawah']] as [$cmd, $ic, $tip])
            <button type="button" class="btn-icon !size-8" title="{{ $tip }}" @mousedown.prevent="cmd('{{ $cmd }}')"><x-icon :name="$ic" class="size-4" /></button>
        @endforeach
        <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-white/10"></span>
        <button type="button" class="btn-icon !size-8 text-xs font-bold" title="Judul 2" @mousedown.prevent="block('h2')">H2</button>
        <button type="button" class="btn-icon !size-8 text-xs font-bold" title="Judul 3" @mousedown.prevent="block('h3')">H3</button>
        <button type="button" class="btn-icon !size-8 text-xs font-bold" title="Paragraf" @mousedown.prevent="block('p')">P</button>
        <span class="mx-1 h-5 w-px bg-slate-200 dark:bg-white/10"></span>
        <button type="button" class="btn-icon !size-8" title="Daftar poin" @mousedown.prevent="cmd('insertUnorderedList')"><x-icon name="list" class="size-4" /></button>
        <button type="button" class="btn-icon !size-8 text-xs font-bold" title="Daftar nomor" @mousedown.prevent="cmd('insertOrderedList')">1.</button>
        <button type="button" class="btn-icon !size-8 text-sm font-bold" title="Kutipan" @mousedown.prevent="block('blockquote')">&ldquo;</button>
        <button type="button" class="btn-icon !size-8" title="Tautan" @mousedown.prevent="link()"><x-icon name="link" class="size-4" /></button>
        <button type="button" class="btn-icon !size-8" title="Hapus format" @mousedown.prevent="cmd('removeFormat')"><x-icon name="x" class="size-4" /></button>
    </div>
    <div x-ref="area" contenteditable="true" @input="sync()" @blur="sync()" class="rich min-h-[14rem] max-h-[28rem] overflow-y-auto px-4 py-3 text-sm outline-none"></div>
    <input type="hidden" name="{{ $name }}" :value="form.{{ $name }}">
</div>
