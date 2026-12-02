<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Services\AssetLinearSearchService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index(Request $request, AssetLinearSearchService $searcher)
    {
        $allAssets = Asset::with(['category', 'location'])->orderBy('id')->get();
        $assets = $searcher->search($allAssets, (string) $request->query('q', ''));
        return view('assets.index', ['assets' => $assets, 'keyword' => $request->query('q', '')]);
    }

    public function create()
    {
        return view('assets.form', ['asset' => new Asset(), 'categories' => Category::orderBy('name')->get(), 'locations' => Location::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Asset::create($data);
        return redirect()->route('assets.index')->with('success', 'Data inventaris berhasil ditambahkan.');
    }

    public function edit(Asset $asset)
    {
        return view('assets.form', ['asset' => $asset, 'categories' => Category::orderBy('name')->get(), 'locations' => Location::orderBy('name')->get()]);
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($this->validated($request, $asset));
        return redirect()->route('assets.index')->with('success', 'Data inventaris berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        if ($asset->loans()->exists() || $asset->transactions()->exists()) {
            return back()->with('error', 'Barang sudah memiliki riwayat transaksi/peminjaman dan tidak dapat dihapus. Ubah status atau datanya tanpa menghapus riwayat.');
        }
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Data inventaris berhasil dihapus.');
    }

    private function validated(Request $request, ?Asset $asset = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('assets', 'code')->ignore($asset?->id)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'location_id' => ['required', 'exists:locations,id'],
            'quantity' => ['required', 'integer', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['required', Rule::in(['baik', 'rusak_ringan', 'rusak_berat'])],
            'acquisition_date' => ['nullable', 'date'],
            'source' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
