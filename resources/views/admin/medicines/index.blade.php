@extends('admin.layout')
@section('title', 'Medicines')
@section('content')

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">💊 Medicines</h1>
        <p class="text-gray-400 text-sm mt-1">মোট {{ $medicines->total() }}টি ওষুধ</p>
    </div>
    <div class="flex gap-3">
        <form method="GET" class="flex">
            <input type="text" name="q" value="{{ $search }}" placeholder="Medicine খুঁজুন..."
                   class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald w-56">
        </form>
        <a href="{{ route('admin.medicines.create') }}" class="gradient-brand rounded-xl px-5 py-2.5 font-syne font-bold text-sm text-white shadow-md shadow-emerald/30">+ নতুন ওষুধ</a>
    </div>
</div>

<div class="bg-white rounded-2xl border-2 overflow-hidden" style="border-color:rgba(13,159,110,0.08);">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-400 text-xs uppercase tracking-wide border-b border-gray-100">
                <th class="p-4">#</th>
                <th class="p-4">Image</th>
                <th class="p-4">Name</th>
                <th class="p-4">Generic</th>
                <th class="p-4">Company</th>
                <th class="p-4">Price</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Type</th>
                <th class="p-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($medicines as $m)
                <tr class="border-b border-gray-50 hover:bg-mist/50">
                    <td class="p-4 text-gray-400">#{{ $m->medicine_id }}</td>
                    <td class="p-4">
                        <div class="w-10 h-10 rounded-lg overflow-hidden bg-mist">
                            <img src="{{ $m->image_url }}" class="w-full h-full object-cover" onerror="this.onerror=null;this.src='{{ asset('images/default.png') }}'">
                        </div>
                    </td>
                    <td class="p-4 font-semibold">{{ $m->name }}</td>
                    <td class="p-4 text-emerald">{{ $m->generic_name }}</td>
                    <td class="p-4 text-gray-500">{{ $m->company }}</td>
                    <td class="p-4 font-bold">৳{{ number_format($m->price, 2) }}</td>
                    <td class="p-4">
                        <span class="font-bold {{ $m->stock < 10 ? 'text-rose-500' : 'text-emerald-dark' }}">{{ $m->stock }}</span>
                    </td>
                    <td class="p-4">
                        <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full" style="background:{{ $m->type === 'OTC' ? '#d1fae5' : '#fee2e2' }};">{{ $m->type }}</span>
                    </td>
                    <td class="p-4">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.medicines.edit', $m->medicine_id) }}" class="text-emerald font-semibold hover:underline">Edit</a>
                            <form action="{{ route('admin.medicines.destroy', $m->medicine_id) }}" method="POST" onsubmit="return confirm('মুছে ফেলতে চান?')">
                                @csrf @method('DELETE')
                                <button class="text-rose-500 font-semibold hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="p-8 text-center text-gray-400">কোনো medicine পাওয়া যায়নি।</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $medicines->links() }}</div>

@endsection
