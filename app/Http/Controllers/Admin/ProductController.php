<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        // Mengambil produk beserta kategori dan varian (untuk menghitung stok/harga)
        // Pagination 10 item per halaman
        $products = Product::with(['category', 'variants', 'images'])->latest()->paginate(15);

        return view('admin.products.index', compact('products'));
    }
    public function create()
    {
        // Ambil kategori untuk dropdown
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Validasi gambar utama
            // Validasi Array Varian
            'variants' => 'required|array|min:1',
            'variants.*.sku' => 'required|string|distinct',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // 1. Simpan Produk Utama
            $product = Product::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . Str::random(5),
                'description' => $request->description,
                'status' => $request->status,
            ]);

            // 2. Upload & Simpan Gambar (Sementara handle 1 gambar utama dulu sesuai request simple)
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_primary' => true,
                ]);
            }

            // 3. Simpan Varian (Looping array dari input dinamis)
            foreach ($request->variants as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $variant['sku'],
                    'price' => $variant['price'],
                    'stock' => $variant['stock'],
                ]);
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Product unit initialized successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'System Error: ' . $e->getMessage())->withInput();
        }
    }

    // ... method index, create, store yang sudah ada ...

    // 1. TAMPILKAN FORM EDIT
    public function edit(Product $product)
    {
        $categories = Category::all();
        // Load relasi variants dan images agar bisa ditampilkan di form
        $product->load(['variants', 'images']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    // 2. PROSES UPDATE DATA
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Nullable karena user mungkin tidak ganti gambar
            // Validasi Varian
            'variants' => 'required|array|min:1',
            'variants.*.sku' => 'required|string', // unique validation agak tricky saat update, kita skip dulu untuk simplifikasi
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.stock' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Update Info Dasar
            $product->update([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'slug' => Str::slug($request->name) . '-' . Str::random(5), // Regenerate slug (opsional)
                'description' => $request->description,
                'status' => $request->status,
            ]);

            // Cek Update Gambar
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                $oldImage = $product->images()->where('is_primary', true)->first();
                if ($oldImage) {
                    Storage::disk('public')->delete($oldImage->image);
                    $oldImage->delete();
                }

                // Upload baru
                $path = $request->file('image')->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image' => $path,
                    'is_primary' => true,
                ]);
            }

            // Update Varian (Cara Simpel: Hapus Lama, Buat Baru)
            // Ini cara paling aman untuk memastikan data sinkron dengan input form dinamis
            $product->variants()->delete(); // Soft delete jika trait aktif, atau force delete

            foreach ($request->variants as $variant) {
                ProductVariant::create([
                    'product_id' => $product->id,
                    'sku' => $variant['sku'],
                    'price' => $variant['price'],
                    'stock' => $variant['stock'],
                ]);
            }

            DB::commit();
            return redirect()->route('admin.products.index')->with('success', 'Product data updated successfully.');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Update Failed: ' . $e->getMessage());
        }
    }

    // 3. HAPUS PRODUK
    public function destroy(Product $product)
    {
        try {
            // Hapus File Gambar Fisik
            foreach ($product->images as $img) {
                Storage::disk('public')->delete($img->image);
            }

            // Hapus Data (Karena SoftDelete aktif di model, ini akan jadi soft delete)
            // Jika ingin hapus permanen gunakan $product->forceDelete();
            $product->delete();

            return redirect()->route('admin.products.index')->with('success', 'Product moved to trash.');
        } catch (\Exception $e) {
            return back()->with('error', 'Delete Failed: ' . $e->getMessage());
        }
    }
}