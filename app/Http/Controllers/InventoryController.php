<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        // Ambil data lab komputer dengan item dan kategori
        $labs = Location::with(['items.category'])
            ->where('type', 'lab')
            ->orderBy('name')
            ->get();

        // Ambil data kelas dengan item dan kategori
        $classrooms = Location::with(['items.category'])
            ->where('type', 'classroom')
            ->orderBy('name')
            ->get();

        // Hitung total item per kategori
        $totalItems = [
            'labs' => $labs->sum(function($lab) {
                return $lab->items->count();
            }),
            'classrooms' => $classrooms->sum(function($classroom) {
                return $classroom->items->count();
            })
        ];

        return view('inventory.index', compact('labs', 'classrooms', 'totalItems'));
        return view('inventory.index', compact('labs', 'classrooms', 'totalItems'));
        return view('inventory.index', compact('labs', 'classrooms', 'totalItems'));
    }
}
