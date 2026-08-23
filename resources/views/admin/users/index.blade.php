@extends('admin.layout')
@section('title', 'Users')
@section('content')

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">👥 Users</h1>
        <p class="text-gray-400 text-sm mt-1">মোট {{ $users->total() }}জন ব্যবহারকারী</p>
    </div>
    <form method="GET">
        <input type="text" name="q" value="{{ $search }}" placeholder="Name বা Email খুঁজুন..."
               class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald w-64">
    </form>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">#</th>
                <th class="p-4">Name</th>
                <th class="p-4">Email</th>
                <th class="p-4">Phone</th>
                <th class="p-4">Role</th>
                <th class="p-4">Joined</th>
                <th class="p-4">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $u)
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 text-gray-400">#{{ $u->user_id }}</td>
                    <td class="p-4 font-semibold">{{ $u->name }}</td>
                    <td class="p-4 text-gray-500">{{ $u->email }}</td>
                    <td class="p-4 text-gray-500">{{ $u->phone }}</td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full" style="background:{{ $u->role === 'admin' ? '#fee2e2' : '#d1fae5' }};">{{ $u->role }}</span>
                    </td>
                    <td class="p-4 text-gray-400 text-xs">{{ optional($u->created_at)->format('d M, Y') }}</td>
                    <td class="p-4">
                        @if($u->role !== 'admin')
                            <form action="{{ route('admin.users.destroy', $u->user_id) }}" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                            </form>
                        @else
                            <span class="text-gray-300 text-xs">—</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="p-8 text-center text-gray-400">কোনো ব্যবহারকারী পাওয়া যায়নি।</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>

@endsection
