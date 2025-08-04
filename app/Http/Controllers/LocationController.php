<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::orderBy('type')
            ->orderBy('name')
            ->paginate(10);

        $labCount = Location::where('type', 'lab')->count();
        $classroomCount = Location::where('type', 'classroom')->count();

        return view('locations.index', compact('locations', 'labCount', 'classroomCount'));
    }

    public function create()
    {
        return view('locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
            'type' => 'required|in:lab,classroom',
            'description' => 'nullable|string'
        ], [
            'type.in' => 'Tipe harus Lab atau Kelas',
            'name.unique' => 'Nama Ruangan sudah digunakan'
        ]);

        try {
            DB::beginTransaction();

            Location::create($validated);

            DB::commit();
            return redirect()->route('locations.index')
                ->with('success', 'Ruangan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan Ruangan: ' . $e->getMessage());
        }
    }

    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $location->id,
            'type' => 'required|in:lab,classroom',
            'description' => 'nullable|string'
        ]);

        try {
            DB::beginTransaction();

            $location->update($validated);

            DB::commit();
            return redirect()->route('locations.index')
                ->with('success', 'Ruangan berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui Ruangan: ' . $e->getMessage());
        }
    }

    public function destroy(Location $location)
    {
        try {
            DB::beginTransaction();

            // Cek apakah lokasi memiliki item
            if ($location->items()->exists()) {
                return redirect()->back()
                    ->with('error', 'Tidak dapat menghapus Ruangan yang memiliki item');
            }

            $location->delete();

            DB::commit();
            return redirect()->route('locations.index')
                ->with('success', 'Ruangan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus Ruangan: ' . $e->getMessage());
        }
    }
}
