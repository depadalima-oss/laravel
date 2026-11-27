<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Menampilkan daftar product
    public function index()
    {
        return view('products.index');
    }

    // Mengambil data product untuk Tabulator
    public function apiData()
    {
        $products = Product::latest()->get();

        return response()->json($products);
    }

    // Menambahkan product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['required', 'string'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $validated['image'] = $request->file('image')
            ->store('products', 'public');

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil ditambahkan.');
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $product = Product::findOrFail($id);

        return view('products.edit', compact('product'));
    }

    // Memperbarui product
    public function update(Request $request, string $id)
    {
        $product = Product::findOrFail($id);

        // Validasi data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Ambil data selain foto
        $data = $request->only([
            'name',
            'price',
            'stock',
            'description',
        ]);

        // Jika memilih foto baru
        if ($request->hasFile('image')) {

            // Simpan foto baru terlebih dahulu
            $newImage = $request->file('image')
                ->store('products', 'public');

            // Hapus foto lama
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Masukkan foto baru ke database
            $data['image'] = $newImage;
        }

        // Update data product
        $product->update($data);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil diperbarui!');
    }

    // Menghapus product
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // Hapus gambar dari storage
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Hapus data product
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product berhasil dihapus!');
    }
}
