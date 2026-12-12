{{--
    White content card.  <x-card title="Patient Information"> ... </x-card>
    Optional: step="1" shows a numbered circle before the title.
    Optional slot: actions (right side of the title bar).
--}}
@props(['title' => null, 'subtitle' => null, 'padding' => true, 'step' => null])

<section {{ $attributes->merge(['class' => 'min-w-0 rounded-card border border-line bg-surface shadow-sm']) }}>
    @if ($title)
        <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-4 sm:px-6">
            <div class="flex min-w-0 items-start gap-3">
                @if ($step)
                    <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-primary-50 text-sm font-extrabold text-primary-700">{{ $step }}</span>
                @endif
                <div>
                    <h2 class="font-display text-lg font-extrabold text-slate-800">{{ $title }}</h2>
                    @if ($subtitle)
                        <p class="text-sm text-slate-500">{{ $subtitle }}</p>
                    @endif
                </div>
            </div>
            @isset($actions)
                <div class="shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    <div class="{{ $padding ? 'p-4 sm:p-6' : '' }}">
        {{ $slot }}
    </div>
</section>
