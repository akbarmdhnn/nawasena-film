@extends('admin.layouts.app')

@section('title', $portfolio->exists ? 'Edit Portofolio' : 'Portofolio Baru')
@section('heading', $portfolio->exists ? 'Edit Portofolio' : 'Portofolio Baru')

@section('content')
@php
    $input = 'block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/30';
@endphp

<a href="{{ route('admin.portofolio.index') }}" class="inline-block text-sm font-semibold text-slate-500 hover:text-slate-800">← Kembali</a>

<form method="POST" enctype="multipart/form-data"
      action="{{ $portfolio->exists ? route('admin.portofolio.update', $portfolio) : route('admin.portofolio.store') }}"
      class="grid gap-6 lg:grid-cols-3">
    @csrf
    @if ($portfolio->exists) @method('PUT') @endif

    <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
        <div>
            <label for="title" class="mb-1 block text-sm font-semibold text-slate-700">Judul <span class="text-red-500">*</span></label>
            <input type="text" id="title" name="title" value="{{ old('title', $portfolio->title) }}" required maxlength="150" class="{{ $input }}">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="category" class="mb-1 block text-sm font-semibold text-slate-700">Kategori <span class="text-red-500">*</span></label>
                <select id="category" name="category" class="{{ $input }}">
                    @foreach (['photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video'] as $v => $l)
                        <option value="{{ $v }}" @selected(old('category', $portfolio->category) === $v)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="package_id" class="mb-1 block text-sm font-semibold text-slate-700">Paket terkait</label>
                <select id="package_id" name="package_id" class="{{ $input }}">
                    <option value="">— Tidak ada —</option>
                    @foreach ($packages as $p)
                        <option value="{{ $p->id }}" @selected((string) old('package_id', $portfolio->package_id) === (string) $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label for="video_url" class="mb-1 block text-sm font-semibold text-slate-700">Link video <span class="font-normal text-slate-400">(YouTube/Vimeo, opsional)</span></label>
            <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $portfolio->video_url) }}" maxlength="255" class="{{ $input }}" placeholder="https://www.youtube.com/watch?v=…">
        </div>

        <div>
            <label for="description" class="mb-1 block text-sm font-semibold text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="4" maxlength="2000" class="{{ $input }}">{{ old('description', $portfolio->description) }}</textarea>
        </div>
    </div>

    <div class="space-y-5">
        <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div>
                <label for="sort_order" class="mb-1 block text-sm font-semibold text-slate-700">Urutan tampil</label>
                <input type="number" id="sort_order" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $portfolio->sort_order) }}" class="{{ $input }}">
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                <input type="hidden" name="is_featured" value="0">
                <input type="checkbox" name="is_featured" value="1" class="rounded border-slate-300" @checked(old('is_featured', $portfolio->is_featured))>
                Tandai sebagai unggulan
            </label>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="mb-2 text-sm font-semibold text-slate-700">Gambar</p>
            @if ($portfolio->exists)
                <img src="{{ $portfolio->image_url }}" alt="" class="mb-3 aspect-[4/3] w-full rounded-lg border border-slate-200 object-cover">
                @if ($portfolio->image_path)
                    <label class="mb-3 flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300"> Hapus gambar saat ini
                    </label>
                @endif
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/*"
                   class="block w-full cursor-pointer rounded-lg border border-slate-300 text-sm file:mr-3 file:cursor-pointer file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white">
            <p class="mt-1 text-xs text-slate-500">JPG/PNG/WEBP, maks. 4 MB. Kosong = gambar placeholder.</p>
        </div>

        <button class="w-full rounded-lg bg-brand-600 px-4 py-3 text-sm font-bold text-white hover:bg-brand-700">
            {{ $portfolio->exists ? 'Simpan perubahan' : 'Tambah item' }}
        </button>
    </div>
</form>
@endsection