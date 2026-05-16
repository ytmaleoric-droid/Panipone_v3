<x-layouts.app>
<div class="mx-auto max-w-4xl space-y-6">
    <a href="{{ route('tanod.complaints') }}" class="text-sm text-brand-600 hover:underline">← Back</a>

    <div class="card"><div class="card-body">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-xs uppercase tracking-wider text-slate-500">Reference</p>
                <p class="font-mono text-lg">{{ $complaint->reference_no }}</p>
                <h1 class="mt-1 text-xl font-bold">{{ $complaint->title }}</h1>
            </div>
            <x-status-badge :status="$complaint->status"/>
        </div>
        <p class="mt-3 whitespace-pre-line text-sm text-slate-700">{{ $complaint->description }}</p>
    </div></div>

    <div class="card"><div class="card-body">
        <h2 class="font-semibold">Update status</h2>
        <form method="POST" action="{{ route('tanod.complaints.status', $complaint) }}" class="mt-3 grid gap-3 sm:grid-cols-3">
            @csrf
            <x-select name="status" label="Status" required
                :options="['pending_review'=>'Pending Review','under_investigation'=>'Under Investigation','scheduled_for_mediation'=>'Scheduled for Mediation','scheduled_for_hearing'=>'Scheduled for Hearing','resolved'=>'Resolved','dismissed'=>'Dismissed','escalated'=>'Escalated']"
                :value="$complaint->status" />
            <div class="sm:col-span-2"><x-textarea name="notes" rows="2" label="Investigation / resolution notes" :value="$complaint->resolution_notes"/></div>
            <div class="sm:col-span-3 flex justify-end"><button class="btn-primary">Update</button></div>
        </form>
    </div></div>

    <div class="grid gap-4 md:grid-cols-2">
        <div class="card"><div class="card-body">
            <h2 class="font-semibold">Schedule mediation</h2>
            <form method="POST" action="{{ route('tanod.complaints.mediation', $complaint) }}" class="mt-3 space-y-2">
                @csrf
                <x-input name="scheduled_at" type="datetime-local" label="Date &amp; time" required/>
                <x-input name="venue"        label="Venue" required/>
                <button class="btn-primary">Schedule</button>
            </form>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="font-semibold">Schedule hearing</h2>
            <form method="POST" action="{{ route('tanod.complaints.hearing', $complaint) }}" class="mt-3 space-y-2">
                @csrf
                <x-input name="scheduled_at" type="datetime-local" label="Date &amp; time" required/>
                <x-input name="venue"        label="Venue" required/>
                <button class="btn-primary">Schedule</button>
            </form>
        </div></div>
    </div>
</div>
</x-layouts.app>
