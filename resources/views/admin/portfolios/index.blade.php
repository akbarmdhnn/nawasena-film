@extends('admin.layouts.app')

@section('title', 'Portofolio')
@section('heading', 'Portofolio')

@section('content')
@php $catLabel = ['photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video']; @endphp

<div class="flex items-center justify-between">
    <p class="text-sm text-slate-600">{{ $portfolios->total() }} item · 9 teratas (unggulan dulu) tampil di beranda.</p>
    <a href="{{ route('admin.portofolio.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white hover:bg-brand-700">+ Item baru</a>
</div>

@if ($portfolios->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">Belum ada item portofolio.</div>
@else
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($portfolios as $item)
            <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="relative aspect-[4/3] bg-slate-100">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" class="h-full w-full object-cover">
                    <span class="absolute left-2 top-2 rounded-full bg-white/90 px-2.5 py-0.5 text-[11px] font-bold text-slate-800">{{ $catLabel[$item->category] ?? $item->category }}</span>
                    @if ($item->is_featured)<span class="absolute right-2 top-2 rounded-full bg-brand-500 px-2.5 py-0.5 text-[11px] font-bold text-slate-900">★ Unggulan</span>@endif
                </div>
                <div class="p-4">
                    <p class="truncate font-semibold text-slate-900">{{ $item->title }}</p>
                    <p class="truncate text-xs text-slate-500">{{ $item->package?->name ?? 'Tanpa paket' }} · urutan {{ $item->sort_order }}</p>
                    <div class="mt-3 flex gap-2">
                        <a href="{{ route('admin.portofolio.edit', $item) }}" class="flex-1 rounded-lg border border-slate-300 px-3 py-1.5 text-center text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                        <form method="POST" action="{{ route('admin.portofolio.destroy', $item) }}" class="flex-1"
                              data-confirm
                              data-confirm-title="Hapus item portofolio?"
                              data-confirm-message="Item {{ $item->title }} akan dihapus permanen."
                              data-confirm-label="Ya, hapus"
                              data-confirm-variant="danger">
                            @csrf @method('DELETE')
                            <button class="w-full rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
    <div>{{ $portfolios->links() }}</div>
@endif
@endsection