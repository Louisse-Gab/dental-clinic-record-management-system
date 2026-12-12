<x-app-layout>
    <x-slot name="title">Dentists</x-slot>

    <x-slot name="header">
        <x-page-header title="Dentists" subtitle="The clinic's dentists, their specializations and workload.">
            <x-slot name="actions">
                <x-link-button :href="route('dentists.create')" icon="plus">Add Dentist</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-4 flex items-start gap-2 rounded-card border border-primary-200 bg-primary-50 px-4 py-3 text-sm text-primary-900">
            <x-icon name="key" class="mt-0.5 size-5 shrink-0" />
            <span>Dentists who need to log in get their record automatically when you create a Dentist account in <a href="{{ route('users.index') }}" class="font-bold underline">Users</a>. Records added here are for dentists without a login.</span>
        </div>

        <x-data-table :search="true" search-placeholder="Search name, specialization or contact...">
            <x-slot name="head">
                <th>Dentist</th>
                <th>Specialization</th>
                <th>Contact</th>
                <th>Login Account</th>
                <th>Workload</th>
                <th class="text-right">Actions</th>
            </x-slot>

            @forelse ($dentists as $dentist)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <x-avatar :dentist="$dentist" class="size-10" />
                            <span class="font-extrabold text-slate-800">{{ $dentist->dentist_name }}</span>
                        </div>
                    </td>
                    <td><x-badge color="sky">{{ $dentist->specialization }}</x-badge></td>
                    <td class="whitespace-nowrap">{{ $dentist->contact_information ?: '—' }}</td>
                    <td class="text-sm">
                        @if ($dentist->user)
                            <x-badge :dot="true" :color="$dentist->user->isActive() ? 'green' : 'amber'">{{ '@'.$dentist->user->username }}</x-badge>
                        @else
                            <span class="text-slate-500">No login</span>
                        @endif
                    </td>
                    <td class="whitespace-nowrap text-xs text-slate-600">
                        <span class="font-bold text-slate-800">{{ $dentist->upcoming_count }}</span> upcoming<br>
                        {{ $dentist->appointments_count }} {{ \Illuminate\Support\Str::plural('appointment', $dentist->appointments_count) }} · {{ $dentist->treatment_records_count }} {{ \Illuminate\Support\Str::plural('treatment', $dentist->treatment_records_count) }}
                    </td>
                    <td>
                        <x-table-actions
                            :edit="route('dentists.edit', $dentist)"
                            :delete="$dentist->user_id || $dentist->appointments_count || $dentist->treatment_records_count ? null : route('dentists.destroy', $dentist)"
                            :item="$dentist->dentist_name" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <x-empty-state icon="badge" :title="request('search') ? 'No dentists match your search' : 'No dentists yet'" message="Add a dentist, or create a Dentist account in Users.">
                            <x-link-button :href="route('dentists.create')" icon="plus">Add Dentist</x-link-button>
                        </x-empty-state>
                    </td>
                </tr>
            @endforelse

            @if ($dentists->hasPages())
                <x-slot name="footer">{{ $dentists->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
