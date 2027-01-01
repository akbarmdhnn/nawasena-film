@extends('admin.layouts.app')

@section('title', 'Paket')
@section('heading', 'Katalog Paket')

@section('content')
@php
    $catLabel = ['photo' => 'Foto', 'video' => 'Video', 'combo' => 'Foto + Video'];
@endphp

<div class="flex items-center justify-between">
    <p class="text-sm text-slate-600">{{ $packages->count() }} paket · tampil di situs hanya yang aktif.</p>
    <a href="{{ route('admin.paket.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white hover:bg-brand-700">+ Paket baru</a>
</div>

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-4 py-3">Paket</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Durasi</th>
                    <th class="px-4 py-3">Booking</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($packages as $p)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $p->cover_url }}" alt="" class="h-12 w-16 rounded-md object-cover">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-900">{{ $p->name }}</p>
                                    <p class="text-xs text-slate-400">#{{ $p->sort_order }} · /{{ $p->slug }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3">{{ $catLabel[$p->category] ?? $p->category }}</td>
                        <td class="whitespace-nowrap px-4 py-3 font-semibold">{{ $p->price_formatted }}</td>
                        <td class="px-4 py-3">{{ $p->duration_hours }} jam</td>
                        <td class="px-4 py-3">{{ $p->bookings_count }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.paket.toggle', $p) }}"
                                  data-confirm
                                  data-confirm-title="{{ $p->is_active ? 'Nonaktifkan paket?' : 'Aktifkan paket?' }}"
                                  data-confirm-message="{{ $p->is_active ? 'Paket '.$p->name.' akan disembunyikan dari katalog situs.' : 'Paket '.$p->name.' akan ditampilkan di katalog situs.' }}"
                                  data-confirm-label="{{ $p->is_active ? 'Ya, nonaktifkan' : 'Ya, aktifkan' }}"
                                  data-confirm-variant="primary">
                                @csrf @method('PATCH')
                                <button title="Klik untuk mengubah">
                                    @include('admin.partials.badge', ['color' => $p->is_active ? 'green' : 'gray', 'label' => $p->is_active ? 'Aktif' : 'Nonaktif'])
                                </button>
                            </form>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <a href="{{ route('admin.paket.edit', $p) }}" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Edit</a>
                            <form method="POST" action="{{ route('admin.paket.destroy', $p) }}" class="inline"
                                  data-confirm
                                  data-confirm-title="Hapus paket?"
                                  data-confirm-message="Paket {{ $p->name }} akan dihapus permanen."
                                  data-confirm-label="Ya, hapus"
                                  data-confirm-variant="danger">
                                @csrf @method('DELETE')
                                <button @disabled($p->bookings_count > 0) title="{{ $p->bookings_count > 0 ? 'Sudah punya booking, nonaktifkan saja' : 'Hapus' }}"
                                        class="rounded-lg bg-red-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-40">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-12 text-center text-slate-500">Belum ada paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection