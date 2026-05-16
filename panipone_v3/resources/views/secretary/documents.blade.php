<x-layouts.app>
<h1 class="text-2xl font-bold">Document requests</h1>

<div class="card mt-6 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr><th class="p-3">Ref</th><th class="p-3">Resident</th><th class="p-3">Document</th><th class="p-3">Status</th><th class="p-3">Action</th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($documents as $d)
                <tr x-data="{open:false}">
                    <td class="p-3 font-mono text-xs">{{ $d->reference_no }}</td>
                    <td class="p-3">{{ $d->user->full_name }}</td>
                    <td class="p-3">{{ $d->document_label }}</td>
                    <td class="p-3"><x-status-badge :status="$d->status"/></td>
                    <td class="p-3">
                        @if ($d->status === 'pending_review')
                            <button type="button" @click="open=!open" class="btn-primary">Approve</button>
                        @elseif ($d->status === 'ready_for_pickup')
                            <form method="POST" action="{{ route('secretary.documents.release', $d) }}">@csrf
                                <button class="btn-success">Release</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @if ($d->status === 'pending_review')
                <tr x-show="open" x-cloak><td colspan="5" class="bg-slate-50 p-3">
                    <form method="POST" action="{{ route('secretary.documents.approve', $d) }}" class="grid gap-3 sm:grid-cols-3">
                        @csrf
                        <x-input  name="pickup_date"     type="date" label="Pickup Date" required />
                        <x-input  name="pickup_schedule" label="Pickup Schedule" required placeholder="8:00 AM - 12:00 PM" />
                        <div class="sm:col-span-3">
                            <x-textarea name="claim_requirements" rows="2" label="Claim Requirements (optional)" />
                        </div>
                        <div class="sm:col-span-3 flex justify-end gap-2">
                            <button class="btn-success">Approve &amp; Notify</button>
                        </div>
                    </form>
                </td></tr>
                @endif
            @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-500">No documents.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $documents->links() }}</div>
</x-layouts.app>
