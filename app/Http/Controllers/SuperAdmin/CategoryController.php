<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $sort = $request->input('sort', 'name_asc');

        $query = Category::withCount('items')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });

        // Hitung max items
        $maxItems = Category::has('items')
            ->withCount('items')
            ->get()
            ->max('items_count') ?: 1;

        switch ($sort) {
            case 'name_asc':
                $query->orderBy('name');
                break;
            case 'name_desc':
                $query->orderByDesc('name');
                break;
            case 'items_asc':
                $query->orderBy('items_count');
                break;
            case 'items_desc':
                $query->orderByDesc('items_count');
                break;
        }

        $categories = $query->paginate(6);

        // Tambahkan parameter query string manual
        $categories->appends($request->query());

        return view('super_admin.categories.index', compact('categories', 'maxItems'));
    }

    public function create()
    {
        return view('super_admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string'
        ], [
            'name.unique' => 'Nama kategori sudah digunakan'
        ]);

        try {
            DB::transaction(function () use ($validated) {
                Category::create($validated);
            });

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Kategori berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    public function edit(Category $category)
    {
        return view('super_admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string'
        ]);

        try {
            DB::transaction(function () use ($category, $validated) {
                $category->update($validated);
            });

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Kategori berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category)
    {
        try {
            DB::transaction(function () use ($category) {
                if ($category->items()->exists()) {
                    throw new \Exception('Tidak dapat menghapus kategori yang memiliki item');
                }
                $category->delete();
            });

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Kategori berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }
}
