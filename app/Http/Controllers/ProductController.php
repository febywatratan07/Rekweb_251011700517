<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        // $user = auth::user();
        // dump($user);
        // dd($user);

        $search = $request->query('search');
        Log::info('Proses dimulai');
        Log::debug('Data user:', ['search' => $search]);

        $response = Http::withToken(config('api.token'))
            ->acceptJson()
            ->get(config('api.base_url') . '/products');

        if ($response->failed()) {
            Log::warning('Percobaan login banyak', ['status' => $response->status()]);
            Log::error('Gagal mengambil data produk');
            return view('products.index', [
                'products' => [],
                'search'   => $search,
                'error'    => 'Gagal mengambil data dari API (status ' . $response->status() . ').',
            ]);
        }

        $products = $response->object()->data ?? [];

        if ($search) {
            $products = array_filter($products, function ($p) use ($search) {
                return stripos($p->name, $search) !== false
                    || stripos($p->description ?? '', $search) !== false;
            });
        }

        return view('products.index', [
            'products' => array_values($products),
            'search'   => $search,
        ]);
    }

    public function show($id)
    {
        try {
            $product = Product::findOrFail($id);

            //dump($product->toArray);

        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return back()->with('error', 'Data tidak ditemukan');
        }

        dd($product->getAttributes());
        return view('products.show', compact('product'));
    }

    // Khusus admin (dijaga middleware role:admin di routes)
    public function create()
    {
        return view('products.create');
    }

    // Store data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('storage/products');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $validated['image'] = 'products/' . $filename;
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Form edit
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:100',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'stock'       => 'required|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($product->image && file_exists(public_path('storage/' . $product->image))) {
                unlink(public_path('storage/' . $product->image));
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('storage/products');

            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $validated['image'] = 'products/' . $filename;
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    // Hapus data
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(public_path('storage/' . $product->image))) {
            unlink(public_path('storage/' . $product->image));
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}