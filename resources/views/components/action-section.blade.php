<div {{ $attributes->merge(['class' => 'md:grid md:grid-cols-3 md:gap-6']) }}>
    <x-section-title>
        <x-slot name="title">{{ $title }}</x-slot>
        <x-slot name="description">{{ $description }}</x-slot>
    </x-section-title>

    <div class="mt-4 md:col-span-2 md:mt-0">
        <div class="rounded-card border border-line bg-surface p-4 shadow-sm sm:p-6">
            {{ $content }}
        </div>
    </div>
</div>
