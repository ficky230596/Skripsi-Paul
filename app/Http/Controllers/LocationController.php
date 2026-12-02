<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('name')->paginate(15);
        return view('master.locations', compact('locations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:locations,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        Location::create($data);
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, Location $location)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('locations', 'name')->ignore($location->id)],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $location->update($data);
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy(Location $location)
    {
        if ($location->assets()->exists()) {
            return back()->with('error', 'Lokasi masih digunakan oleh data inventaris.');
        }
        $location->delete();
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
