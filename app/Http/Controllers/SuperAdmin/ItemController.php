<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Item;
use App\Models\Location;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;

class ItemController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $search = request('search');
        $locationId = request('location');
        $categoryId = request('category');
        $status = request('status');

        $items = Item::with(['location', 'category'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%$search%")
                    ->orWhereHas('location', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    })
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', "%$search%");
                    });
            })
            ->when($locationId, function ($query) use ($locationId) {
                $query->where('location_id', $locationId);
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        $locations = Location::all();
        $categories = Category::all();

        return view('super_admin.items.index', compact('items', 'locations', 'categories'));
    }

    public function create()
    {
        $groupedLocations = Location::all()->groupBy('type');

        $locations = [
            'lab' => $groupedLocations->get('lab', collect()),
            'classroom' => $groupedLocations->get('classroom', collect())
        ];

        $categories = Category::all();
        return view('super_admin.items.create', compact('locations', 'categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'location_id' => 'required|exists:locations,id',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:baru,dipakai,diperbaiki,rusak'
        ], [
            'location_id.required' => 'Lokasi wajib dipilih',
            'category_id.required' => 'Kategori wajib dipilih',
            'quantity.min' => 'Jumlah minimal 1'
        ]);

        try {
            DB::beginTransaction();

            Item::create($validated);

            DB::commit();
            return redirect()->route('super-admin.items.index')
                ->with('success', 'Item berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan item: ' . $e->getMessage());
        }
    }

    public function show(Item $item)
    {
        return view('super_admin.items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $groupedLocations = Location::all()->groupBy('type');

        $locations = [
            'lab' => $groupedLocations->get('lab', collect()),
            'classroom' => $groupedLocations->get('classroom', collect())
        ];

        $categories = Category::all();
        return view('super_admin.items.edit', compact('item', 'locations', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'location_id' => 'required|exists:locations,id',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:baru,dipakai,diperbaiki,rusak'
        ]);

        try {
            DB::beginTransaction();

            $item->update($validated);

            DB::commit();
            return redirect()->route('super-admin.items.index')
                ->with('success', 'Item berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui item: ' . $e->getMessage());
        }
    }

    public function destroy(Item $item)
    {
        try {
            DB::beginTransaction();

            $item->delete();

            DB::commit();
            return redirect()->route('super-admin.items.index')
                ->with('success', 'Item berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus item: ' . $e->getMessage());
        }
    }
}
