@extends('admin.layouts.app')

@section('title', $package->exists ? 'Edit Paket' : 'Paket Baru')
@section('heading', $package->exists ? 'Edit Paket' : 'Paket Baru')

@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
    $featuresText = old('features_text', implode("\n", $package->features ?? []));
@endphp

<a href="{{ route('admin.paket.index') }}" class="inline-block text-sm font-semibold text-slate-500 hover:text-slate-800">← Kembali</a>

<form method="POST" enctype="multipart/form-data"
      action="{{ $package->exists ? route('admin.paket.update', $package) : route('admin.paket.store') }}"
      class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if ($package->exists) @method('PUT') @endif

    <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Nama paket <span class="text-red-500">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $package->name) }}" required maxlength="150" class="{{ $input }}">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="slug" class="mb-1 block text-sm font-semibold text-slate-700">Slug <span class="font-normal text-slate-400">(otomatis dari nama)</span></label>
                <input type="text" id="slug" name="slug" value="{{ old('slug', $package->slug) }}" maxlength="150" class="{{ $input }}" placeholder="wedding-photography">
            </div>
            <div>
                <label for="category" class="mb-1 block text-sm font-semibold text-slate-700">Kategori <span class="text-red-500">*</span></label>
                <select id="category" name="category" class="{{ $input }}">
                    @foreach (['photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('category', $package->category) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="price" class="mb-1 block text-sm font-semibold text-slate-700">Harga (Rp) <span class="text-red-500">*</span></label>
                <input type="number" id="price" name="price" min="0" max="999999999" step="1000" required
                       value="{{ old('price', $package->exists ? (int) $package->price : '') }}" class="{{ $input }}">
            </div>
            <div>
                <label for="duration_hours" class="mb-1 block text-sm font-semibold text-slate-700">Durasi (jam) <span class="text-red-500">*</span></label>
                <input type="number" id="duration_hours" name="duration_hours" min="1" max="12" required
                       value="{{ old('duration_hours', $package->duration_hours) }}" class="{{ $input }}">
                <p class="mt-1 text-xs text-slate-500">Maksimal 12 jam (kapasitas harian studio).</p>
            </div>
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="3" maxlength="2000" class="{{ $input }}">{{ old('description', $package->description) }}</textarea>
        </div>

        <div>
            <label for="features_text" class="mb-1 block text-sm font-semibold text-slate-700">Fitur / yang didapat</label>
            <textarea id="features_text" name="features_text" rows="6" class="{{ $input }}" placeholder="Satu fitur per baris">{{ $featuresText }}</textarea>
            <p class="mt-1 text-xs text-slate-500">Satu fitur per baris, maksimal 12 baris.</p>
        </div>
    </div>

    <div class="space-y-5">
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <label for="sort_order" class="mb-1 block text-sm font-semibold text-slate-700">Urutan tampil</label>
                <input type="number" id="sort_order" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $package->sort_order) }}" class="{{ $input }}">
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300" @checked(old('is_active', $package->is_active))>
                Aktif (tampil & bisa dibooking)
            </label>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="mb-2 text-sm font-semibold text-slate-700">Gambar sampul</p>
            @if ($package->exists)
                <img src="{{ $package->cover_url }}" alt="" class="mb-3 aspect-[4/3] w-full rounded-lg border border-slate-200 object-cover">
                @if ($package->cover_image)
                    <label class="mb-3 flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="remove_cover" value="1" class="rounded border-slate-300"> Hapus gambar saat ini
                    </label>
                @endif
            @endif
            <input type="file" name="cover_image" accept=".jpg,.jpeg,.png,.webp,image/*"
                   class="block w-full cursor-pointer rounded-lg border border-slate-300 text-sm file:mr-3 file:cursor-pointer file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white">
            <p class="mt-1 text-xs text-slate-500">JPG/PNG/WEBP, maks. 4 MB. Kosong = gambar placeholder.</p>
        </div>

        <button class="w-full rounded-lg bg-brand-600 px-4 py-3 text-sm font-bold text-white hover:bg-brand-700">
            {{ $package->exists ? 'Simpan perubahan' : 'Buat paket' }}
        </button>
        @if ($package->exists)
            <p class="text-xs text-slate-500">Perubahan harga/durasi tidak mengubah booking lama (harga & durasi tersimpan saat booking dibuat).</p>
        @endif
    </div>
</form>
@endsection