{{--
    Shows a message after an action. Already included in layouts/app.blade.php.
    In a controller:  return redirect()->route('patients.index')->with('success', 'Patient added successfully.');
                      return back()->with('error', 'Something went wrong.');
--}}
@foreach (['success' => 'check-circle', 'error' => 'warning'] as $type => $icon)
    @if (session($type))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition class="px-4 pt-6 sm:px-6 lg:px-8">
            <div class="flex items-start gap-3 rounded-card border px-4 py-3 text-sm font-semibold {{ $type === 'success' ? 'border-success-200 bg-success-50 text-success-800' : 'border-danger-200 bg-danger-50 text-danger-800' }}" role="status">
                <x-icon :name="$icon" class="mt-0.5 size-5 shrink-0" />
                <span class="flex-1">{{ session($type) }}</span>
                <button type="button" x-on:click="show = false" class="opacity-70 hover:opacity-100" aria-label="Dismiss">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
        </div>
    @endif
@endforeach
