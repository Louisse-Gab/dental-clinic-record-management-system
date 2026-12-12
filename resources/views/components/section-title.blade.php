<div class="flex justify-between md:col-span-1">
    <div>
        <h3 class="font-display text-lg font-extrabold text-slate-800">{{ $title }}</h3>

        <p class="mt-1 text-sm text-slate-600">
            {{ $description }}
        </p>
    </div>

    <div>
        {{ $aside ?? '' }}
    </div>
</div>
