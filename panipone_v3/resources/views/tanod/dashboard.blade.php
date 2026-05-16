<x-layouts.app>
<h1 class="text-2xl font-bold">Tanod Dashboard</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card label="Open Blotter Records"  :value="$open_blotter"       tone="warn"/>
    <x-stat-card label="Pending Complaints"    :value="$pending_complaints" tone="danger"/>
    <x-stat-card label="Mediation Today"       :value="$today_mediation"    tone="brand"/>
    <x-stat-card label="Hearings Today"        :value="$today_hearing"      tone="brand"/>
</div>

<div class="card mt-6"><div class="card-body">
    <h2 class="font-semibold">Recent blotter entries</h2>
    <ul class="mt-3 space-y-2 text-sm">
        @forelse ($recent_blotter as $b)
            <li class="flex items-center justify-between border-b py-2 last:border-0">
                <span>{{ $b->reference_no }} — {{ $b->incident_type }}</span>
                <x-status-badge :status="$b->status"/>
            </li>
        @empty
            <li class="text-slate-500">No blotter entries.</li>
        @endforelse
    </ul>
</div></div>
</x-layouts.app>
