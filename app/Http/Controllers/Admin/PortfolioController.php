<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PortfolioRequest;
use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $portfolios = Portfolio::with('package')
            ->orderBy('sort_order')->orderByDesc('id')
            ->paginate(12);

        return view('admin.portfolios.index', compact('portfolios'));
    }

    public function create(): View
    {
        $portfolio = new Portfolio([
            'category'   => 'photo',
            'sort_order' => ((int) Portfolio::max('sort_order')) + 1,
        ]);

        return view('admin.portfolios.form', [
            'portfolio' => $portfolio,
            'packages'  => Package::orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function store(PortfolioRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('portfolios', 'public');
        }

        Portfolio::create($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Item portofolio ditambahkan.');
    }

    public function edit(Portfolio $portfolio): View
    {
        return view('admin.portfolios.form', [
            'portfolio' => $portfolio,
            'packages'  => Package::orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function update(PortfolioRequest $request, Portfolio $portfolio): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('image')) {
            $this->deleteFile($portfolio->image_path);
            $data['image_path'] = $request->file('image')->store('portfolios', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteFile($portfolio->image_path);
            $data['image_path'] = null;
        }

        $portfolio->update($data);

        return redirect()->route('admin.portofolio.index')->with('success', 'Portofolio diperbarui.');
    }

    public function destroy(Portfolio $portfolio): RedirectResponse
    {
        $this->deleteFile($portfolio->image_path);
        $portfolio->delete();

        return redirect()->route('admin.portofolio.index')->with('success', 'Item portofolio dihapus.');
    }

    private function deleteFile(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }
}