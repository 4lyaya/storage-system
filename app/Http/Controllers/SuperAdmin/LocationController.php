<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount('items')
            ->orderBy('type')
            ->orderBy('name')
            ->filter(request(['search']))
            ->paginate(4)
            ->withQueryString();

        $counts = Location::selectRaw('
            SUM(CASE WHEN type = "lab" THEN 1 ELSE 0 END) as lab_count,
            SUM(CASE WHEN type = "classroom" THEN 1 ELSE 0 END) as classroom_count
        ')->first();

        return view('super_admin.locations.index', [
            'locations' => $locations,
            'labCount' => $counts->lab_count,
            'classroomCount' => $counts->classroom_count
        ]);
    }

    public function create()
    {
        return view('super_admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
            'type' => 'required|in:lab,classroom',
            'description' => 'nullable|string|max:500'
        ], [
            'type.in' => 'Tipe harus Lab atau Kelas',
            'name.unique' => 'Nama Ruangan sudah digunakan',
            'description.max' => 'Deskripsi maksimal 500 karakter'
        ]);

        try {
            DB::beginTransaction();

            Location::create($validated);

            DB::commit();
            return redirect()->route('super-admin.locations.index')
                ->with('success', 'Ruangan berhasil ditambahkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan ruangan: ' . $e->getMessage());
        }
    }

    public function edit(Location $location)
    {
        return view('super_admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $location->id,
            'type' => 'required|in:lab,classroom',
            'description' => 'nullable|string|max:500'
        ], [
            'type.in' => 'Tipe harus Lab atau Kelas',
            'name.unique' => 'Nama Ruangan sudah digunakan',
            'description.max' => 'Deskripsi maksimal 500 karakter'
        ]);

        try {
            DB::beginTransaction();

            $location->update($validated);

            DB::commit();
            return redirect()->route('super-admin.locations.index')
                ->with('success', 'Ruangan berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui ruangan: ' . $e->getMessage());
        }
    }

    public function destroy(Location $location)
    {
        try {
            DB::beginTransaction();

            if ($location->items()->exists()) {
                throw new \Exception('Tidak dapat menghapus ruangan yang masih memiliki item');
            }

            $location->delete();

            DB::commit();
            return redirect()->route('super-admin.locations.index')
                ->with('success', 'Ruangan berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus ruangan: ' . $e->getMessage());
        }
    }
}
