<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * 1. INDEX: Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * 2. CREATE: Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * 3. STORE: Menyimpan kategori baru dengan validasi unik
     */
    public function store(Request $request)
    {
        // Validasi agar name dan slug harus diisi dan bersifat unik (belum pernah ada)
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'slug'        => 'required|string|max:255|unique:categories,slug',
            'description' => 'nullable|string',
        ]);

        Category::create([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'description' => $request->description,
            'is_active'   => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    /**
     * 4. SHOW: Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('categories.show', compact('category'));
    }

    /**
     * 5. EDIT: Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * 6. UPDATE: Memperbarui data kategori dengan pengecualian ID
     */
    public function update(Request $request, Category $category)
    {
        // Validasi unik dengan mengabaikan ID kategori ini sendiri saat di-edit
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'slug'        => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update([
            'name'        => $request->name,
            'slug'        => $request->slug,
            'description' => $request->description,
            'is_active'   => $request->has('is_active') ? true : false,
        ]);

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    /**
     * 7. DESTROY: Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        // ✨ TANTANGAN: Cek apakah kategori ini masih punya produk yang berstatus aktif
        // Menyesuaikan kolom pengecekan ke kolom 'status' bernilai 'active' sesuai skema tabel products
        $hasActiveProducts = $category->products()->where('status', 'active')->exists();

        if ($hasActiveProducts) {
            // Jika ada produk aktif, batalkan penghapusan dan kirim pesan error
            return redirect()->route('categories.index')
                ->with('error', 'Kategori gagal dihapus karena masih memiliki produk yang aktif!');
        }

        // Jika tidak ada produk aktif, data aman untuk dihapus
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus!');
    }
}
