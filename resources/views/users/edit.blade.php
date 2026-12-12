<x-app-layout>
    @php $back = \App\Support\BackLink::resolve(route('users.index', ['status' => $account->status]), 'Users'); @endphp

    <x-slot name="title">Edit User</x-slot>

    <x-slot name="header">
        <x-page-header :title="'Edit '.$account->name" :subtitle="$account->portalName().' · '.$account->statusLabel().' account · @'.$account->username">
            <x-slot name="actions">
                <x-link-button :href="$back['url']" variant="secondary" icon="arrow-left">Back to {{ $back['label'] }}</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <form method="POST" action="{{ route('users.update', $account) }}" class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8" novalidate>
        @csrf
        <input type="hidden" name="_back" value="{{ $back['url'] }}">
        @method('PUT')

        @if ($account->is(auth()->user()))
            <div class="mb-6 flex items-start gap-2 rounded-card border border-primary-200 bg-primary-50 px-4 py-3 text-sm text-primary-800">
                <x-icon name="shield" class="mt-0.5 size-5 shrink-0" />
                This is your own account. You can update your details, but you can't change your own role or delete yourself.
            </div>
        @endif

        @include('users._form')

        <div class="mt-6 flex justify-end gap-2">
            <x-link-button :href="$back['url']" variant="secondary">Cancel</x-link-button>
            <x-button>
                <x-icon name="check" class="size-4" />
                Save Changes
            </x-button>
        </div>
    </form>
</x-app-layout>
