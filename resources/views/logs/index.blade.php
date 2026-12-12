<x-app-layout>
    <x-slot name="title">Logs</x-slot>

    <x-slot name="header">
        <x-page-header title="Activity Logs" :subtitle="'Every add, edit, delete and approval done in the system · '.$todayCount.' today'" />
    </x-slot>

    @php
        $verbColors = [
            'Deleted' => 'red', 'Rejected' => 'red',
            'Added' => 'green', 'Created' => 'green', 'Approved' => 'green', 'Booked' => 'green',
            'Updated' => 'blue',
        ];
    @endphp

    <div class="space-y-4 px-4 py-6 sm:px-6 lg:px-8">
        {{-- Filters --}}
        <form method="GET" class="grid gap-3 rounded-card border border-line bg-surface p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-5 lg:items-end">
            <div class="lg:col-span-2">
                <label for="search" class="mb-1.5 block text-sm font-bold text-slate-700">Keyword</label>
                <x-input id="search" name="search" type="search" class="block w-full" :value="request('search')" placeholder="e.g. patient, appointment, approved" />
            </div>
            <div>
                <label for="user" class="mb-1.5 block text-sm font-bold text-slate-700">User</label>
                <select id="user" name="user" class="block w-full rounded-control border-slate-300 py-2.5 text-sm shadow-sm focus:border-primary-500 focus:ring-4 focus:ring-primary-100">
                    <option value="">Everyone</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected((int) $userId === (int) $u->id)>{{ $u->name }} ({{ $u->roleLabel() }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label for="from" class="mb-1.5 block text-sm font-bold text-slate-700">From</label>
                    <x-input id="from" name="from" type="date" class="block w-full" :value="$from" />
                </div>
                <div>
                    <label for="to" class="mb-1.5 block text-sm font-bold text-slate-700">To</label>
                    <x-input id="to" name="to" type="date" class="block w-full" :value="$to" />
                </div>
            </div>
            <div class="flex gap-2">
                <x-button class="flex-1">
                    <x-icon name="search" class="size-4" />
                    Filter
                </x-button>
                @if ($filtered)
                    <x-link-button :href="route('logs.index')" variant="secondary">Clear</x-link-button>
                @endif
            </div>
        </form>

        <x-data-table>
            <x-slot name="head">
                <th>Date &amp; Time</th>
                <th>User</th>
                <th>Action</th>
            </x-slot>

            @forelse ($logs as $log)
                @php
                    $verb = \Illuminate\Support\Str::before($log->action, ' ');
                    $color = $verbColors[$verb] ?? 'slate';
                @endphp
                <tr>
                    <td class="whitespace-nowrap">
                        <div class="font-bold text-slate-800">{{ $log->date_time->format('M j, Y') }}</div>
                        <div class="text-xs text-slate-500" title="{{ $log->date_time->diffForHumans() }}">{{ $log->date_time->format('g:i:s A') }}</div>
                    </td>
                    <td class="whitespace-nowrap">
                        @if ($log->user)
                            <div class="font-bold text-slate-800">{{ $log->user->name }}</div>
                            <div class="text-xs text-slate-500">{{ $log->user->roleLabel() }} · {{ '@'.$log->user->username }}</div>
                        @else
                            <span class="text-slate-500">Deleted user</span>
                        @endif
                    </td>
                    <td>
                        <div class="flex items-start gap-2">
                            <x-badge :color="$color" class="mt-0.5 shrink-0">{{ $verb }}</x-badge>
                            <span class="text-slate-700">{{ \Illuminate\Support\Str::after($log->action, ' ') }}</span>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">
                        <x-empty-state icon="list"
                            :title="$filtered ? 'No logs match these filters' : 'No activity yet'"
                            :message="$filtered ? 'Try a wider date range or a different user.' : 'Actions done in the system will be recorded here.'" />
                    </td>
                </tr>
            @endforelse

            @if ($logs->hasPages())
                <x-slot name="footer">{{ $logs->links() }}</x-slot>
            @endif
        </x-data-table>
    </div>
</x-app-layout>
