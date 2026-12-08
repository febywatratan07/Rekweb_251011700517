<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductClientController extends Controller
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('API_BASE_URL', 'http://rekweb_251011700517.test/api');
    }

    // Semua request ke API lewat sini, otomatis bawa Bearer Token
    protected function api(): PendingRequest
    {
        return Http::withToken((string) config('services.api.token'))
            ->timeout(5)
            ->acceptJson();
    }

    // GET semua produk
    public function index(Request $request)
    {
        $search = $request->query('search');
        log::info('Proses dimulai');
        log::debug('Data user:', ['search' => $search]);

        try {
            $response = $this->api()->get("{$this->baseUrl}/products", ['search' => $search]);

            if ($response->successful()) {
                $products = $response->json()['data'] ?? [];
                return view('products_client.index', compact('products', 'search'));
            }

            Log::warning('Percobaan login banyak');

            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Gagal memuat API: ' . $response->status());
        } catch (\Exception $e) {
            Log::error('Gagal mengambil data produk', ['pesan' => $e->getMessage()]);

            return view('products_client.index', ['products' => [], 'search' => $search])
                ->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('products_client.create');
    }

    // POST produk baru
    public function store(Request $request)
    {
        try {
            $response = $this->api()
                ->post("{$this->baseUrl}/products", $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', $response->json()['message']);
            }

            // Validasi gagal di API -> teruskan pesan errornya
            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json()['errors'] ?? []);
            }

            return back()->withInput()->with('error', 'Gagal simpan ke API: ' . $response->status());
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan produk', ['pesan' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // GET 1 produk buat form edit
    public function edit(string $id)
    {
        $response = $this->api()->get("{$this->baseUrl}/products/{$id}");

        if ($response->successful()) {
            $product = $response->json()['data'];
            return view('products_client.edit', compact('product'));
        }

        return redirect()->route('client.products.index')
            ->with('error', 'Produk tidak ditemukan di API.');
    }

    // PUT update produk
    public function update(Request $request, string $id)
    {
        try {
            $response = $this->api()
                ->put("{$this->baseUrl}/products/{$id}", $request->only(['name', 'description', 'price', 'stock']));

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil diupdate!');
            }

            if ($response->status() === 422) {
                return back()->withInput()->withErrors($response->json()['errors'] ?? []);
            }

            return back()->withInput()->with('error', 'Gagal update ke API: ' . $response->status());
        } catch (\Exception $e) {
            Log::error('Gagal mengupdate produk', ['pesan' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }

    // DELETE produk
    public function destroy(string $id)
    {
        try {
            $response = $this->api()->delete("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return redirect()->route('client.products.index')
                    ->with('success', 'Produk berhasil dihapus dari API.');
            }

            return back()->with('error', 'Gagal menghapus data di API.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus produk', ['pesan' => $e->getMessage()]);

            return back()->with('error', 'Koneksi ke API gagal: ' . $e->getMessage());
        }
    }
}