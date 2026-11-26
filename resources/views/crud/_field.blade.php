{{-- Satu field form berbasis konfigurasi. Variabel: $f (definisi field), $opts (pilihan select), $cfg --}}
@if (! isset($f['name']))
    <h4 class="sm:col-span-2 mt-2 flex items-center gap-2 border-b border-slate-100 pb-2 text-xs font-bold tracking-wider text-emerald-700 uppercase dark:border-white/[0.06] dark:text-emerald-400">{{ $f['section'] }}</h4>
@else
    @php
        $n = $f['name'];
        $type = $f['type'];
        $span = $f['span'] ?? (in_array($type, ['textarea', 'richtext', 'tone', 'icon'], true) ? 2 : 1);
        $required = ! empty($f['required']) || (isset($f['rules']) && str_contains(is_array($f['rules']) ? implode('|', $f['rules']) : $f['rules'], 'required'));
        $err = $errors->has($n) ? 'has-error' : '';
    @endphp
    <div class="{{ $span == 2 ? 'sm:col-span-2' : '' }} min-w-0">
        @if ($type === 'checkbox')
            <label class="flex cursor-pointer items-center gap-2.5 py-1.5 text-sm font-medium text-slate-700 dark:text-slate-300">
                <input type="checkbox" name="{{ $n }}" value="1" class="check" x-model="form.{{ $n }}"> {{ $f['label'] }}
            </label>
        @else
            <label class="label" for="f_{{ $n }}">{{ $f['label'] }} @if ($required)<span class="text-rose-500">*</span>@endif</label>
            @switch($type)
                @case('textarea')
                    <textarea id="f_{{ $n }}" name="{{ $n }}" rows="{{ $f['rows'] ?? 3 }}" x-model="form.{{ $n }}" placeholder="{{ $f['placeholder'] ?? '' }}" class="input {{ $err }}"></textarea>
                    @break
                @case('richtext')
                    <x-editor :name="$n" />
                    @break
                @case('select')
                    <select id="f_{{ $n }}" name="{{ $n }}" x-model="form.{{ $n }}" class="input {{ $err }}">
                        <option value="">{{ $f['empty'] ?? '— Pilih —' }}</option>
                        @foreach ($opts as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @break
                @case('tone')
                    <input type="hidden" name="{{ $n }}" :value="form.{{ $n }}">
                    <div class="flex flex-wrap gap-2">
                        @foreach ($f['options'] as $c)
                            <button type="button" @click="form.{{ $n }} = '{{ $c }}'" class="tone-{{ $c }} size-8 rounded-full ring-offset-2 ring-offset-white transition dark:ring-offset-[#0e1816]"
                                style="background: var(--tone-solid)" :class="form.{{ $n }} === '{{ $c }}' ? 'ring-2 ring-slate-900 dark:ring-white scale-110' : 'opacity-80 hover:opacity-100'" title="{{ $c }}"></button>
                        @endforeach
                    </div>
                    @break
                @case('icon')
                    <input type="hidden" name="{{ $n }}" :value="form.{{ $n }}">
                    <div class="grid grid-cols-6 gap-1.5 sm:grid-cols-10">
                        @foreach ($f['options'] as $ic)
                            <button type="button" @click="form.{{ $n }} = '{{ $ic }}'" class="flex size-9 items-center justify-center rounded-lg ring-1 transition"
                                :class="form.{{ $n }} === '{{ $ic }}' ? 'bg-emerald-600 text-white ring-emerald-600' : 'text-slate-500 ring-slate-200 hover:bg-slate-50 dark:ring-white/10 dark:hover:bg-white/5'" title="{{ $ic }}"><x-icon :name="$ic" class="size-[18px]" /></button>
                        @endforeach
                    </div>
                    @break
                @case('image')
                @case('file')
                    <div class="flex items-center gap-3">
                        @if ($type === 'image')
                            <template x-if="form._file_{{ $n }}"><img :src="form._file_{{ $n }}" class="size-12 shrink-0 rounded-xl object-cover ring-1 ring-slate-200 dark:ring-white/10" alt=""></template>
                        @endif
                        <div class="min-w-0 flex-1">
                            <input id="f_{{ $n }}" type="file" name="{{ $n }}" accept="{{ $type === 'image' ? 'image/png,image/jpeg,image/webp' : ($f['accept'] ?? '') }}"
                                class="block w-full text-sm text-slate-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-emerald-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100 dark:file:bg-emerald-500/15 dark:file:text-emerald-300">
                            <p class="mt-1 text-xs text-slate-500" x-show="form._file_{{ $n }} && ! {{ $type === 'image' ? 'true' : 'false' }}" x-cloak>Berkas saat ini: <span x-text="form._file_{{ $n }}"></span></p>
                        </div>
                    </div>
                    @if (empty($f['required']))
                        <label class="mt-1.5 flex cursor-pointer items-center gap-2 text-xs text-slate-500" x-show="form._file_{{ $n }}" x-cloak><input type="checkbox" name="remove_{{ $n }}" value="1" class="check"> Hapus {{ $type === 'image' ? 'gambar' : 'berkas' }} saat ini</label>
                    @endif
                    @break
                @default
                    <input id="f_{{ $n }}" type="{{ match ($type) { 'email' => 'email', 'number' => 'number', 'date' => 'date', 'time' => 'time', 'url' => 'url', 'password' => 'password', default => 'text' } }}" name="{{ $n }}"
                        @if ($type === 'number') step="{{ $f['step'] ?? 'any' }}" min="{{ $f['min'] ?? 0 }}" @if (isset($f['max_value'])) max="{{ $f['max_value'] }}" @endif @endif
                        x-model="form.{{ $n }}" placeholder="{{ $f['placeholder'] ?? '' }}" autocomplete="off" class="input {{ $err }}">
            @endswitch
            @if (! empty($f['hint']))<p class="hint">{{ $f['hint'] }}</p>@endif
        @endif
        @error($n)<p class="error-text">{{ $message }}</p>@enderror
    </div>
@endif
