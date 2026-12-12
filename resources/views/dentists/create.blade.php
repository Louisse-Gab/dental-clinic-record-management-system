<x-app-layout>
    @php $back = \App\Support\BackLink::resolve(route('dentists.index'), 'Dentists'); @endphp

    <x-slot name="title">Add Dentist</x-slot>

    <x-slot name="header">
        <x-page-header title="Add Dentist" subtitle="For dentists without a login. To give a dentist a login, create a Dentist account in Users.">
            <x-slot name="actions">
                <x-link-button :href="$back['url']" variant="secondary" icon="arrow-left">Back to {{ $back['label'] }}</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <form method="POST" action="{{ route('dentists.store') }}" class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8" enctype="multipart/form-data" novalidate>
        @csrf
        <input type="hidden" name="_back" value="{{ $back['url'] }}">

        @include('dentists._form')

        <div class="mt-6 flex justify-end gap-2">
            <x-link-button :href="$back['url']" variant="secondary">Cancel</x-link-button>
            <x-button>
                <x-icon name="check" class="size-4" />
                Save Dentist
            </x-button>
        </div>
    </form>
</x-app-layout>
