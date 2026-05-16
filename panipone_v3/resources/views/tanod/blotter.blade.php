<x-layouts.app>
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">Blotter Records</h1>
</div>

<div class="grid gap-4 lg:grid-cols-3">
    <div class="card lg:col-span-2 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                <tr><th class="p-3">Ref</th><th class="p-3">Type</th><th class="p-3">Location</th><th class="p-3">When</th><th class="p-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($items as $b)
                    <tr>
                        <td class="p-3 font-mono text-xs">{{ $b->reference_no }}</td>
                        <td class="p-3">{{ $b->incident_type }}</td>
                        <td class="p-3">{{ $b->location }}</td>
                        <td class="p-3">{{ $b->incident_at->format('M d, Y h:i A') }}</td>
                        <td class="p-3"><x-status-badge :status="$b->status"/></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-6 text-center text-slate-500">No blotter entries.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $items->links() }}</div>
    </div>

    <div class="card"><div class="card-body">
        <h2 class="font-semibold">New blotter entry</h2>
        <form method="POST" action="{{ route('tanod.blotter.store') }}" class="mt-3 space-y-2">
            @csrf
            <x-input name="incident_type" label="Incident type" required/>
            <x-input name="location"      label="Location" required/>
            <x-input name="incident_at"   type="datetime-local" label="When" required/>
            <x-textarea name="narrative"  rows="4" label="Narrative" required/>
            <button class="btn-primary w-full">Record</button>
        </form>
    </div></div>
</div>
</x-layouts.app>
