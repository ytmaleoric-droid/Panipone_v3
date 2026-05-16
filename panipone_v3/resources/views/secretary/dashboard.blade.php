<x-layouts.app>
<h1 class="text-2xl font-bold">Secretary Dashboard</h1>
<div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <x-stat-card label="Residents Awaiting Verification" :value="$pending_residents" tone="warn"  icon="👤"/>
    <x-stat-card label="Document Requests"               :value="$pending_documents" tone="brand" icon="📄"/>
    <x-stat-card label="Skills for Review"               :value="$pending_skills"    tone="success" icon="★"/>
    <x-stat-card label="Businesses for Review"           :value="$pending_business"  tone="success" icon="🏪"/>
</div>

<div class="mt-6 grid gap-4 lg:grid-cols-2">
    <div class="card"><div class="card-body">
        <h2 class="font-semibold">Recent complaints</h2>
        <ul class="mt-3 space-y-2 text-sm">
            @foreach ($recent_complaints as $c)
                <li class="flex items-center justify-between border-b py-2 last:border-0">
                    <span>{{ $c->title }} — {{ $c->complainant->full_name }}</span>
                    <x-status-badge :status="$c->status"/>
                </li>
            @endforeach
        </ul>
    </div></div>
    <div class="card"><div class="card-body">
        <h2 class="font-semibold">Quick links</h2>
        <div class="mt-3 grid gap-2">
            <a href="{{ route('secretary.residents') }}" class="btn-secondary justify-start">Verify Residents</a>
            <a href="{{ route('secretary.documents') }}" class="btn-secondary justify-start">Process Documents</a>
            <a href="{{ route('secretary.skills') }}" class="btn-secondary justify-start">Review Skills/Services</a>
            <a href="{{ route('secretary.businesses') }}" class="btn-secondary justify-start">Review Businesses</a>
        </div>
    </div></div>
</div>
</x-layouts.app>
