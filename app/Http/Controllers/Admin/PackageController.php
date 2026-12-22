<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PackageRequest;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount('bookings')->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        $package = new Package([
            'category'       => 'photo',
            'duration_hours' => 2,
            'is_active'      => true,
            'sort_order'     => ((int) Package::max('sort_order')) + 1,
        ]);

        return view('admin.packages.form', compact('package'));
    }

    public function store(PackageRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['cover_image', 'remove_cover']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('packages', 'public');
        }

        Package::create($data);

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil dibuat.');
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(PackageRequest $request, Package $package): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['cover_image', 'remove_cover']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('cover_image')) {
            $this->deleteFile($package->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('packages', 'public');
        } elseif ($request->boolean('remove_cover')) {
            $this->deleteFile($package->cover_image);
            $data['cover_image'] = null;
        }

        $package->update($data);

        return redirect()->route('admin.paket.index')->with('success', 'Paket berhasil diperbarui.');
    }

    public function toggle(Package $package): RedirectResponse
    {
        $package->update(['is_active' => ! $package->is_active]);

        return back()->with('success', 'Paket "'.$package->name.'" kini '.($package->is_active ? 'aktif' : 'nonaktif').'.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->bookings()->exists()) {
            return back()->with('error', 'Paket sudah punya riwayat booking dan tidak bisa dihapus. Nonaktifkan saja agar tidak tampil di situs.');
        }

        $this->deleteFile($package->cover_image);
        $package->delete();

        return redirect()->route('admin.paket.index')->with('success', 'Paket dihapus.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}