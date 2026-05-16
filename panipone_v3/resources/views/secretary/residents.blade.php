<x-layouts.app>
<h1 class="text-2xl font-bold">Verify residents</h1>
<p class="text-sm text-slate-500">Step 1 of the approval chain — your verification is required before Kagawad review.</p>

<div class="card mt-6 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
            <tr><th class="p-3">Name</th><th class="p-3">Email</th><th class="p-3">Purok</th><th class="p-3">Registered</th><th class="p-3"></th></tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($residents as $u)
                <tr>
                    <td class="p-3 font-medium">{{ $u->full_name }}</td>
                    <td class="p-3">{{ $u->email }}</td>
                    <td class="p-3">{{ $u->resident?->purok?->name ?? '—' }}</td>
                    <td class="p-3 text-xs text-slate-500">{{ $u->created_at->diffForHumans() }}</td>
                    <td class="p-3 text-right">
                        <form method="POST" action="{{ route('secretary.residents.verify', $u) }}" class="inline">@csrf
                            <button class="btn-success">Verify</button>
                        </form>
                        <form method="POST" action="{{ route('secretary.residents.reject', $u) }}" class="inline"
                              onsubmit="this.querySelector('[name=reason]').value = prompt('Reason for rejection?') || ''; return !!this.querySelector('[name=reason]').value;">
                            @csrf
                            <input type="hidden" name="reason">
                            <button class="btn-danger">Reject</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-500">No residents awaiting verification.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $residents->links() }}</div>
</x-layouts.app>
