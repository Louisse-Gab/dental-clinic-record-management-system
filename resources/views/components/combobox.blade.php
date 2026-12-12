{{--
    Themed "pick or type" field: a text input with a dropdown of suggestions.
    The arrow is always visible; the list filters as you type; any other value can still be typed.
    Replaces the browser's <datalist>, which cannot be styled and hides its arrow until hover.

    <x-combobox name="specialization" :options="config('clinic.specializations')"
                :value="old('specialization', $dentist->specialization)" placeholder="e.g. Orthodontics" />

    Optional: icon="badge" (leading icon), size="lg" (taller field used on the login/sign-up pages)
--}}
@props(['name', 'options' => [], 'value' => null, 'placeholder' => '', 'icon' => null, 'size' => 'md'])

@php
    $id = $attributes->get('id', $name);
    $invalid = $errors->has($name);
    $listId = $id.'-listbox';

    $field = 'block w-full rounded-control border bg-surface shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-4 '
        .($size === 'lg' ? 'py-3 text-[15px] ' : 'py-2.5 text-sm ')
        .($icon ? 'pl-11 ' : 'pl-3 ')
        .'pr-11 '
        .($invalid
            ? 'border-danger-400 focus:border-danger-500 focus:ring-danger-100'
            : 'border-slate-300 focus:border-primary-500 focus:ring-primary-100');
@endphp

<div class="relative"
     x-data="{
         open: false,
         typed: false,
         active: -1,
         query: @js((string) $value),
         options: @js(array_values($options)),
         get filtered() {
             const q = this.query.toLowerCase().trim();
             if (! this.typed || q === '') return this.options;
             return this.options.filter(o => o.toLowerCase().includes(q));
         },
         show() { this.open = true; this.typed = false; this.active = this.options.indexOf(this.query); },
         choose(option) { this.query = option; this.open = false; this.typed = false; this.$refs.input.focus(); },
         move(step) {
             if (! this.open) return this.show();
             const count = this.filtered.length;
             if (! count) return;
             this.active = (this.active + step + count) % count;
             this.$nextTick(() => this.$refs.list?.children[this.active]?.scrollIntoView({ block: 'nearest' }));
         },
         pick() {
             if (this.open && this.active >= 0 && this.filtered[this.active] !== undefined) {
                 this.choose(this.filtered[this.active]);
                 return true;
             }
             return false;
         },
     }"
     x-on:click.outside="open = false"
     x-on:keydown.escape="open = false">

    @if ($icon)
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 {{ $invalid ? 'text-danger-500' : 'text-slate-400' }}">
            <x-icon :name="$icon" class="size-5" />
        </span>
    @endif

    <input type="text"
           id="{{ $id }}"
           name="{{ $name }}"
           x-ref="input"
           x-model="query"
           x-on:focus="show()"
           x-on:click="open || show()"
           x-on:input="open = true; typed = true; active = -1"
           x-on:keydown.arrow-down.prevent="move(1)"
           x-on:keydown.arrow-up.prevent="move(-1)"
           x-on:keydown.enter="if (pick()) $event.preventDefault()"
           x-on:keydown.tab="open = false"
           value="{{ $value }}"
           placeholder="{{ $placeholder }}"
           autocomplete="off"
           role="combobox"
           aria-autocomplete="list"
           aria-controls="{{ $listId }}"
           x-bind:aria-expanded="open"
           @if ($invalid) aria-invalid="true" @endif
           {{ $attributes->except(['id', 'class'])->merge(['class' => $field.' '.$attributes->get('class')]) }}>

    {{-- Always-visible arrow --}}
    <button type="button"
            x-on:click="open ? (open = false) : (show(), $refs.input.focus())"
            class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-slate-500 hover:text-primary-700 focus:outline-none"
            tabindex="-1"
            aria-label="Show options">
        <svg class="size-5 transition-transform duration-150" x-bind:class="open && 'rotate-180'" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
        </svg>
    </button>

    {{-- Suggestions --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.100ms
         class="absolute left-0 right-0 z-30 mt-1.5 overflow-hidden rounded-card border border-line bg-surface shadow-lg shadow-slate-900/10">
        <ul id="{{ $listId }}" x-ref="list" role="listbox" class="max-h-60 overflow-y-auto py-1.5">
            <template x-for="(option, index) in filtered" :key="option">
                <li role="option"
                    x-bind:aria-selected="option === query"
                    x-on:mousedown.prevent="choose(option)"
                    x-on:mouseenter="active = index"
                    x-bind:class="index === active ? 'bg-primary-50 text-primary-800' : 'text-slate-700'"
                    class="flex cursor-pointer items-center justify-between gap-3 px-3.5 py-2 text-sm font-semibold">
                    <span x-text="option"></span>
                    <svg x-show="option === query" class="size-4 shrink-0 text-primary-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-8 8a1 1 0 0 1-1.4 0l-4-4a1 1 0 1 1 1.4-1.4L8 12.58l7.3-7.3a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                    </svg>
                </li>
            </template>
        </ul>
        <p x-show="filtered.length === 0" class="px-3.5 py-3 text-sm text-slate-500">
            No match. "<span class="font-bold text-slate-700" x-text="query"></span>" will be saved as typed.
        </p>
    </div>
</div>
