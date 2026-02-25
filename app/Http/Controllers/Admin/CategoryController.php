<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class CategoryController extends Controller
{
    public function index()
    {
        // Urutkan dari yang terbaru
        $categories = Category::withCount('products')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                // Hanya anggap duplikat jika data tersebut belum di-soft delete
                Rule::unique('categories')->whereNull('deleted_at')
            ],
        ]);

        // Tambahan: Logika untuk me-restore jika user menginput nama yang sama
        $existing = Category::onlyTrashed()->where('name', $request->name)->first();
        if ($existing) {
            $existing->restore();
            return back()->with('success', 'SYSTEM RESTORED: Existing category has been reactivated.');
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'New category initialized.');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:categories,name,' . $id,
        ]);

        $category = Category::findOrFail($id);
        $category->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return back()->with('success', 'Category data re-calibrated.');
    }

    public function destroy(string $id)
    {
        try {
            $category = Category::findOrFail($id);

            // Cek apakah ada produk yang terikat ke kategori ini
            // Kita gunakan exists() agar lebih cepat daripada count()
            if ($category->products()->exists()) {
                return back()->with('error', 'SYSTEM DENIED: Category "' . $category->name . '" is linked to active product units.');
            }

            $category->delete();

            return back()->with('success', 'PROTOCOL EXECUTED: Category removed from system.');
        } catch (\Exception $e) {
            // Jika ada error database lainnya (misal: foreign key constraint di level DB)
            return back()->with('error', 'CRITICAL ERROR: ' . $e->getMessage());
        }
    }
}