<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Kartu Sambutan Utama -->
            <div style="background: linear-gradient(135deg, #1e293b 0%, #334155 100%); color: white; border-radius: 12px; padding: 32px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 24px;">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                    <div>
                        <span style="background-color: rgba(255, 255, 255, 0.15); padding: 4px 12px; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em;">
                            Role: {{ Auth::check() ? ucfirst(Auth::user()->role) : 'Guest' }}
                        </span>
                        
                        <h3 style="font-size: 1.75rem; font-weight: 700; margin-top: 12px; margin-bottom: 8px;">
                            Selamat Datang, {{ Auth::check() ? Auth::user()->name : 'Guest' }}! 👋
                        </h3>
                        
                        <p style="color: #cbd5e1; font-size: 0.95rem; max-width: 600px; line-height: 1.5;">
                            Selamat datang di Sistem Informasi Manajemen Data & Katalog Produk. Silakan pilih menu di bawah ini untuk mulai mengelola atau melihat data yang tersedia.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kartu Pintasan Menu (Quick Access) -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                
                <!-- Card Mahasiswa -->
                <div style="background-color: white; border-radius: 10px; padding: 24px; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <h4 style="font-size: 1.1rem; font-weight: 600; color: #1f2937; margin-bottom: 8px;">
                        Data Mahasiswa
                    </h4>
                    <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 16px;">
                        Kelola dan lihat daftar informasi mahasiswa yang terdaftar di dalam sistem.
                    </p>
                    <a href="{{ route('mahasiswa.index') }}" style="display: inline-block; background-color: #2563eb; color: white; font-size: 0.875rem; font-weight: 500; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
                        Buka Data Mahasiswa →
                    </a>
                </div>

                <!-- Card Product -->
                <div style="background-color: white; border-radius: 10px; padding: 24px; border: 1px solid #e5e7eb; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                    <h4 style="font-size: 1.1rem; font-weight: 600; color: #1f2937; margin-bottom: 8px;">
                        Katalog Produk
                    </h4>
                    <p style="font-size: 0.875rem; color: #6b7280; margin-bottom: 16px;">
                        Lihat daftar produk, stok, harga, serta kelola katalog barang berdasarkan hak akses.
                    </p>
                    <a href="{{ route('products.index') }}" style="display: inline-block; background-color: #0f172a; color: white; font-size: 0.875rem; font-weight: 500; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
                        Buka Katalog Produk →
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>