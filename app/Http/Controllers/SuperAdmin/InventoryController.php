<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Item;
use App\Models\Location;
use App\Models\Category;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        // Query untuk filter item
        $itemsQuery = Item::query();

        // Filter pencarian
        $itemsQuery->when($request->search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%");
        });

        // Filter status
        $itemsQuery->when($request->status, function ($query, $status) {
            $query->where('status', $status);
        });

        // Filter kategori
        $itemsQuery->when($request->category, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        });

        $filteredItemIds = $itemsQuery->pluck('id');

        // Ambil data lab dengan item yang difilter
        $labs = Location::where('type', 'lab')
            ->with(['items' => function ($query) use ($filteredItemIds) {
                $query->whereIn('id', $filteredItemIds)
                    ->with('category')
                    ->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        // Ambil data kelas dengan item yang difilter
        $classrooms = Location::where('type', 'classroom')
            ->with(['items' => function ($query) use ($filteredItemIds) {
                $query->whereIn('id', $filteredItemIds)
                    ->with('category')
                    ->orderBy('name');
            }])
            ->orderBy('name')
            ->get();

        // Hitung total item
        $totalItems = [
            'labs' => $labs->sum(fn($lab) => $lab->items->count()),
            'classrooms' => $classrooms->sum(fn($class) => $class->items->count())
        ];

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::orderBy('name')->get();

        return view('super_admin.inventory.index', compact(
            'labs',
            'classrooms',
            'totalItems',
            'categories'
        ));
    }
}
