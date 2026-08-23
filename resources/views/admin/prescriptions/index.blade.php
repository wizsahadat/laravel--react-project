@extends('admin.layout')
@section('title', 'Prescriptions')
@section('content')

<div class="flex items-center justify-between mb-6 flex-wrap gap-4">
    <div>
        <h1 class="font-syne font-extrabold text-2xl">📋 Prescriptions</h1>
        <p class="text-gray-400 text-sm mt-1">মোট {{ $prescriptions->total() }}টি প্রেসক্রিপশন জমা হয়েছে</p>
    </div>
    <form method="GET">
        <select name="status" onchange="this.form.submit()" class="border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm outline-none focus:border-emerald">
            <option value="">সব Status</option>
            @foreach(['pending','reviewed','approved','rejected'] as $s)
                <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </form>
</div>

<div class="grid gap-5">
    @forelse($prescriptions as $rx)
        <div class="bg-white rounded-2xl border-2 p-5 flex gap-5 flex-wrap" style="border-color:rgba(13,159,110,0.08);">
            @if($rx->image_url)
                <a href="{{ $rx->image_url }}" target="_blank" class="shrink-0">
                    <img src="{{ $rx->image_url }}" class="w-28 h-28 rounded-xl object-cover border-2 border-gray-100">
                </a>
            @else
                <div class="w-28 h-28 rounded-xl bg-mist flex items-center justify-center text-3xl shrink-0">📄</div>
            @endif

            <div class="flex-1 min-w-[200px]">
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="font-syne font-bold">{{ $rx->patient_name }}</span>
                    <span class="text-[0.65rem] font-bold uppercase px-2 py-0.5 rounded-full"
                          style="background:{{ $rx->status === 'pending' ? '#fef3c7' : ($rx->status === 'rejected' ? '#fee2e2' : '#d1fae5') }};">{{ $rx->status }}</span>
                </div>
                <div class="text-sm text-gray-500 mt-1">📞 {{ $rx->phone }} @if($rx->user) · {{ $rx->user->email }} @endif</div>
                @if($rx->location)<div class="text-sm text-gray-500">📍 {{ $rx->location }}</div>@endif
                @if($rx->duration)<div class="text-sm text-gray-500">💊 {{ $rx->duration }} এর ওষুধ লাগবে</div>@endif
                @if($rx->notes)<div class="text-sm text-gray-500 mt-1">📝 {{ $rx->notes }}</div>@endif
                <div class="text-xs text-gray-400 mt-2">{{ optional($rx->created_at)->format('d M, Y h:i A') }}</div>
            </div>

            <form action="{{ route('admin.prescriptions.status', $rx->id) }}" method="POST" class="flex flex-col gap-2 shrink-0 w-full sm:w-56">
                @csrf
                <select name="status" class="border-2 border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-emerald">
                    @foreach(['pending','reviewed','approved','rejected'] as $s)
                        <option value="{{ $s }}" {{ $rx->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <input type="text" name="admin_note" value="{{ $rx->admin_note }}" placeholder="Admin note (optional)"
                       class="border-2 border-gray-200 rounded-xl px-3 py-2 text-sm outline-none focus:border-emerald">
                <button class="gradient-brand rounded-xl px-4 py-2 font-syne font-bold text-sm text-white">আপডেট করুন</button>
            </form>
        </div>
    @empty
        <div class="bg-white rounded-2xl border-2 p-8 text-center text-gray-400" style="border-color:rgba(13,159,110,0.08);">কোনো প্রেসক্রিপশন জমা হয়নি।</div>
    @endforelse
</div>

<div class="mt-6">{{ $prescriptions->links() }}</div>

@endsection
