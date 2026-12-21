<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $packages   = Package::active()->get();
        $portfolios = Portfolio::orderByDesc('is_featured')->orderBy('sort_order')->limit(9)->get();

        $packagesData = $packages->map(fn (Package $p) => [
            'id'              => $p->id,
            'name'            => $p->name,
            'category'        => $p->category,
            'price'           => (float) $p->price,
            'price_formatted' => $p->price_formatted,
            'duration_hours'  => $p->duration_hours,
        ])->values();

        // Prioritas: input lama (validasi gagal) -> ?paket=ID -> paket pertama
        $wanted            = (int) ($request->old('package_id') ?: $request->query('paket'));
        $selectedPackageId = $packages->contains('id', $wanted)
            ? $wanted
            : (int) $packages->first()?->id;

        return view('home', compact('packages', 'portfolios', 'packagesData', 'selectedPackageId'));
    }
}