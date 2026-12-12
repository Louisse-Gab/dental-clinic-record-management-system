<x-app-layout>
    <x-slot name="title">User Accounts</x-slot>

    <x-slot name="header">
        <x-page-header title="User Accounts" subtitle="Approve sign-ups and manage admin, dentist and employee accounts.">
            <x-slot name="actions">
                <x-link-button :href="route('users.create')" icon="plus">Add User</x-link-button>
            </x-slot>
        </x-page-header>
    </x-slot>

    <div class="px-4 py-6 sm:px-6 lg:px-8">
        @php
            $tabs = [
                'pending' => 'Pending Approval',
                'active' => 'Active',
                'rejected' => 'Rejected',
                'all' => 'All',
            ];
        @endphp

        <x-data-table :search="true" search-placeholder="Search name, username or email...">
            {{-- Status tabs --}}
            <x-slot name="filters">
                <x-filter-tabs label="Filter by status" :tabs="collect($tabs)->map(fn ($label, $key) => [
                    'label' => $label,
                    'href' => route('users.index', ['status' => $key]),
                    'active' => $status === $key,
                    'count' => $key === 'all' ? $counts->sum() : ($counts[$key] ?? 0),
                    'alert' => $key === 'pending',
                ])->values()->all()" />
            </x-slot>

            <x-slot name="head">
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Details</th>
                <th>Status</th>
                <th>Signed Up</th>
                <th class="text-right">Actions</th>
            </x-slot>

            @forelse ($users as $account)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-primary-100 text-xs font-extrabold text-primary-700">{{ $account->initials() }}</span>
                            <div>
                                <div class="font-extrabold text-slate-800">
                                    {{ $account->name }}
                                    @if ($account->is(auth()->user()))
                                        <span class="ms-1 text-xs font-bold text-primary-700">(You)</span>
                                    @endif
                                </div>
                                <div class="text-xs text-slate-500">{{ '@'.$account->username }}</div>
                            </div>
                        </div>
                    </td>
                    <td>{{ $account->email }}</td>
                    <td><x-badge :color="$account->isAdmin() ? 'blue' : ($account->isDentist() ? 'sky' : 'slate')">{{ $account->roleLabel() }}</x-badge></td>
                    <td class="text-xs text-slate-600">
                        @if ($account->isDentist())
                            {{ $account->dentist->specialization ?? $account->registration_details['specialization'] ?? '—' }}<br>
                            {{ $account->dentist->contact_information ?? $account->registration_details['contact_information'] ?? '' }}
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <x-badge :dot="true" :color="['pending' => 'amber', 'active' => 'green', 'rejected' => 'red'][$account->status] ?? 'slate'">{{ $account->statusLabel() }}</x-badge>
                    </td>
                    <td class="whitespace-nowrap text-xs text-slate-500" title="{{ $account->created_at }}">{{ $account->created_at?->diffForHumans() }}</td>
                    <td>
                        <div class="flex items-center justify-end gap-1.5">
                            @unless ($account->isActive())
                                <form method="POST" action="{{ route('users.approve', $account) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-9 items-center gap-1 rounded-control bg-success-700 px-3 text-xs font-extrabold text-white hover:bg-success-800">
                                        <x-icon name="check" class="size-4" /> Approve
                                    </button>
                                </form>
                            @endunless

                            @if ($account->isPending())
                                <form method="POST" action="{{ route('users.reject', $account) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-9 items-center gap-1 rounded-control border border-danger-200 bg-surface px-3 text-xs font-extrabold text-danger-700 hover:bg-danger-50">
                                        <x-icon name="x" class="size-4" /> Reject
                                    </button>
                                </form>
                            @endif

                            <x-table-actions
                                :edit="route('users.edit', $account)"
                                :delete="$account->is(auth()->user()) ? null : route('users.destroy', $account)"
                                :item="$account->name.' ('.$account->roleLabel().')'" />
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        <x-empty-state icon="users"
                            :title="$status === 'pending' ? 'No sign-ups waiting for approval' : 'No accounts found'"
                            :message="$status === 'pending' ? 'New dentist and employee sign-ups will appear here.' : 'Try a different filter or search.'" />
                    </td>
                </tr>
            @endforelse

            @if ($users->hasPages())
                <x-slot name="footer">{{ $users->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
