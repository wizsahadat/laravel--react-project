@extends('layouts.app')

@section('title', 'All Medicines — MediCare Pharmacy')

@section('content')
<div class="min-h-screen" style="background:#f7fdf9;">

    <div class="px-4 sm:px-6 py-12" style="background:linear-gradient(135deg,#0a2e1e,#0d9f6e);">
        <div class="max-w-7xl mx-auto">
            <h1 class="font-syne font-extrabold text-white mb-2" style="font-size:clamp(1.8rem,4vw,2.8rem);">All Medicines</h1>
            <p class="text-white/70">{{ $medicines->total() }} medicine available</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8">

        {{-- Filters --}}
        <form method="GET" action="{{ route('products.index') }}" class="bg-white rounded-3xl p-6 mb-8 flex flex-wrap gap-4 items-center" style="box-shadow:0 4px 20px rgba(0,0,0,0.06);">
            <div class="flex-1 min-w-[220px] flex items-center gap-2 bg-mist border-2 border-emerald/20 rounded-xl px-3.5 py-2">
                <span>🔍</span>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Medicine বা generic name..." class="border-none outline-none bg-transparent text-sm flex-1">
            </div>

            <select name="category" class="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none" onchange="this.form.submit()">
                <option value="">All Categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->category_id }}" @selected(request('category') == $c->category_id)>{{ $c->name }}</option>
                @endforeach
            </select>

            <div class="flex gap-1.5">
                @foreach(['' => 'ALL', 'OTC' => 'OTC', 'Prescription' => 'RX'] as $val => $label)
                    <button type="submit" name="type" value="{{ $val }}"
                        class="px-4 py-2 rounded-lg font-syne font-bold text-sm {{ request('type', '') === $val ? 'bg-emerald text-white' : 'bg-gray-100 text-gray-500' }}">{{ $label }}</button>
                @endforeach
            </div>

            <select name="sort" class="border-2 border-emerald/20 bg-mist rounded-xl px-3.5 py-2 text-sm outline-none" onchange="this.form.submit()">
                <option value="name" @selected(request('sort','name')==='name')>Name A-Z</option>
                <option value="price_asc" @selected(request('sort')==='price_asc')>Price: Low → High</option>
                <option value="price_desc" @selected(request('sort')==='price_desc')>Price: High → Low</option>
            </select>
        </form>

        {{-- Grid --}}
        @if($medicines->isEmpty())
            <div class="text-center py-16 bg-white rounded-3xl">
                <div class="text-5xl mb-4">🔍</div>
                <h3 class="font-syne font-bold text-lg mb-2">কোনো medicine পাওয়া যায়নি</h3>
                <p class="text-gray-400">অন্য keyword বা filter চেষ্টা করুন</p>
            </div>
        @else
            <div class="grid gap-5" style="grid-template-columns:repeat(auto-fill,minmax(240px,1fr));">
                @foreach($medicines as $m)
                    @include('partials.medicine-card', ['m' => $m])
                @endforeach
            </div>

            <div class="mt-10">
                {{ $medicines->links() }}
            </div>
        @endif
    </div>

    @include('partials.footer')
</div>
@endsection
