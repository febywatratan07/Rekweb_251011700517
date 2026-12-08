<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                                Nama Produk
                            </label>
                            <input type="text" name="name" value="{{ $product->name }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                                Deskripsi
                            </label>
                            <textarea name="description" rows="3" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">{{ $product->description }}</textarea>
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                                Harga
                            </label>
                            <input type="number" name="price" value="{{ $product->price }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                                Stok
                            </label>
                            <input type="number" name="stock" value="{{ $product->stock }}" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                        </div>
                        <div style="margin-bottom: 16px;">
                            <label style="display: block; font-weight: bold; margin-bottom: 5px;">
                                Gambar Produk
                            </label>
                            <input type="file" name="image" accept="image/*" class="w-full border rounded p-2" style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;">
                            @error('image') <small class="text-red-600">{{ $message }}<small> @enderror'

                            {{-- Preview Gambar Lama --}}
                            @if ($product->image)
                                <div>
                                    <p class="text-sm text-gray-600">Gambar saat ini:</p>
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="Gambar Produk" width="120" class="rounded shadow">
                                </div>
                            @else
                                <p class="text-gray-500 text-sm mt-2">Belum ada gambar produk.</p>
                            @endif
                        </div>
                        <div>
                            <button type="submit" style="background-color: #f59e0b; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer;">
                                Simpan Perubahan
                            </button>
                            <a href="{{ route('products.index') }}" style="margin-left: 10px; color: #4b5563; text-decoration: none;">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>