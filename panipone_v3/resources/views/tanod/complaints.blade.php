<x-layouts.app>
<h1 class="text-2xl font-bold">Complaints</h1>

<form class="my-4 flex flex-wrap gap-2">
    @foreach (['pending_review','under_investigation','scheduled_for_mediation','scheduled_for_hearing','resolved','dismissed','escalated'] as $s)
        <a href="{{ route('tanod.complaints', ['status' => $s]) }}"
           class="{{ $status === $s ? 'btn-primary' : 'btn-secondary' }}">{{ \Illuminate\Support\Str::headline($s) }}</a>
    @endforeach
    <a href="{{ route('tanod.complaints') }}" class="{{ !$status ? 'btn-primary' : 'btn-secondary' }}">All</a>
</form>

<div class="card overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr><th class="p-3">Ref</th><th class="p-3">Title</th><th class="p-3">Complainant</th><th class="p-3">Status</th><th class="p-3">Filed</th><th class="p-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($items as $c)
                <tr>
                    <td class="p-3 font-mono text-xs">{{ $c->reference_no }}</td>
                    <td class="p-3">{{ $c->title }}</td>
                    <td class="p-3">{{ $c->complainant->full_name }}</td>
                    <td class="p-3"><x-status-badge :status="$c->status"/></td>
                    <td class="p-3">{{ $c->created_at->format('M d, Y') }}</td>
                    <td class="p-3 text-right"><a href="{{ route('tanod.complaints.show', $c) }}" class="text-brand-600 hover:underline">Review</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-6 text-center text-slate-500">No complaints.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
