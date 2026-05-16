<x-layouts.app>
<div class="mb-4 flex items-center justify-between">
    <h1 class="text-2xl font-bold">My Skills &amp; Services</h1>
    <a href="{{ route('resident.skills.create') }}" class="btn-primary">+ Register New</a>
</div>

<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
    @forelse ($items as $s)
        <div class="card"><div class="card-body">
            <div class="flex items-start justify-between">
                <span class="badge-info">{{ $s->display_category }}</span>
                <x-status-badge :status="$s->status"/>
            </div>
            <h3 class="mt-2 font-semibold">{{ $s->title }}</h3>
            <p class="mt-1 line-clamp-3 text-sm text-slate-600">{{ $s->description }}</p>
            <div class="mt-4 flex gap-2">
                <a href="{{ route('resident.skills.edit', $s) }}" class="btn-secondary">Edit</a>
                <form method="POST" action="{{ route('resident.skills.destroy', $s) }}"
                      onsubmit="return confirm('Remove this listing?')">
                    @csrf @method('DELETE')
                    <button class="btn-danger">Delete</button>
                </form>
            </div>
        </div></div>
    @empty
        <p class="text-sm text-slate-500">You have not registered any skills/services yet.</p>
    @endforelse
</div>
<div class="mt-4">{{ $items->links() }}</div>
</x-layouts.app>
