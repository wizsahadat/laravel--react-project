@extends('admin.layout')
@section('title', $medicine->exists ? 'Edit Medicine' : 'Add Medicine')
@section('content')

<h1 class="font-syne font-extrabold text-2xl mb-6">{{ $medicine->exists ? '✏️ Edit Medicine' : '➕ নতুন Medicine যোগ করুন' }}</h1>

@if ($errors->any())
    <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl px-4 py-3 text-sm mb-6">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ $medicine->exists ? route('admin.medicines.update', $medicine->medicine_id) : route('admin.medicines.store') }}"
      enctype="multipart/form-data" class="bg-white rounded-2xl border-2 p-6" style="border-color:rgba(13,159,110,0.08);">
    @csrf
    @if($medicine->exists) @method('PUT') @endif

    <div class="grid gap-5" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Name *</label>
            <input type="text" name="name" value="{{ old('name', $medicine->name) }}" required
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Generic Name</label>
            <input type="text" name="generic_name" value="{{ old('generic_name', $medicine->generic_name) }}"
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Company</label>
            <input type="text" name="company" value="{{ old('company', $medicine->company) }}"
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Drug Class</label>
            <input type="text" name="drug_class" value="{{ old('drug_class', $medicine->drug_class) }}"
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Price (৳) *</label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $medicine->price) }}" required
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Stock *</label>
            <input type="number" name="stock" value="{{ old('stock', $medicine->stock ?? 0) }}" required
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Type *</label>
            <select name="type" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <option value="OTC" {{ old('type', $medicine->type) === 'OTC' ? 'selected' : '' }}>OTC</option>
                <option value="Prescription" {{ old('type', $medicine->type) === 'Prescription' ? 'selected' : '' }}>Prescription</option>
            </select>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Category</label>
            <select name="category_id" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
                <option value="">— নির্বাচন করুন —</option>
                @foreach($categories as $c)
                    <option value="{{ $c->category_id }}" {{ (int) old('category_id', $medicine->category_id) === $c->category_id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Dosage Form</label>
            <input type="text" name="dosage_form" value="{{ old('dosage_form', $medicine->dosage_form) }}" placeholder="Tablet, Syrup, Capsule..."
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Strength</label>
            <input type="text" name="strength" value="{{ old('strength', $medicine->strength) }}" placeholder="500mg"
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">ছবি {{ $medicine->exists && $medicine->image ? '(নতুন দিলে পুরনোটা replace হবে)' : '' }}</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2 text-sm outline-none focus:border-emerald">
            @if($medicine->exists && $medicine->image)
                <img src="{{ $medicine->image_url }}" class="w-16 h-16 rounded-lg object-cover mt-2" onerror="this.style.display='none'">
            @endif
        </div>
    </div>

    <div class="grid gap-5 mt-5" style="grid-template-columns:1fr 1fr;">
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Description</label>
            <textarea name="description" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">{{ old('description', $medicine->description) }}</textarea>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Indications</label>
            <textarea name="indications" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">{{ old('indications', $medicine->indications) }}</textarea>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Dosage</label>
            <textarea name="dosage" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">{{ old('dosage', $medicine->dosage) }}</textarea>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-500 mb-1 block">Side Effects</label>
            <textarea name="side_effects" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">{{ old('side_effects', $medicine->side_effects) }}</textarea>
        </div>
        <div class="md:col-span-2">
            <label class="text-xs font-bold text-gray-500 mb-1 block">Contraindications</label>
            <textarea name="contraindications" rows="3" class="w-full border-2 border-gray-200 rounded-xl px-3.5 py-2.5 text-sm outline-none focus:border-emerald">{{ old('contraindications', $medicine->contraindications) }}</textarea>
        </div>
    </div>

    <div class="flex gap-3 mt-6">
        <button type="submit" class="gradient-brand rounded-xl px-6 py-3 font-syne font-bold text-white shadow-md shadow-emerald/30">
            {{ $medicine->exists ? '✓ আপডেট করুন' : '✓ যোগ করুন' }}
        </button>
        <a href="{{ route('admin.medicines.index') }}" class="border-2 border-gray-200 rounded-xl px-6 py-3 font-syne font-bold text-gray-500">বাতিল</a>
    </div>
</form>

@endsection
