<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Kategori') }}
            </h2>
            <a href="{{ route('categories.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded font-medium text-sm">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Nama -->
                    <div class="mb-4">
                        <label for="name" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Nama Kategori <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-blue-500 @error('name') border-red-500 @enderror"
                            value="{{ old('name', $category->name) }}"
                            required
                        >
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="mb-4">
                        <label for="slug" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Slug <span class="text-red-500">*</span></label>
                        <input 
                            type="text" 
                            id="slug" 
                            name="slug" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-blue-500 @error('slug') border-red-500 @enderror"
                            value="{{ old('slug', $category->slug) }}"
                            required
                        >
                        @error('slug')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-4">
                        <label for="description" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Deskripsi</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-blue-500 @error('description') border-red-500 @enderror"
                            rows="4"
                        >{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label for="image" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Gambar</label>
                        
                        @if ($category->image)
                            <div class="mb-3">
                                <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" class="h-32 w-32 object-cover rounded">
                            </div>
                        @endif

                        <input 
                            type="file" 
                            id="image" 
                            name="image" 
                            accept="image/jpeg,image/png,image/jpg,image/gif"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-blue-500 @error('image') border-red-500 @enderror"
                        >
                        @error('image')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                        <small class="text-gray-500 dark:text-gray-400">Maksimal ukuran: 2MB. Format: JPEG, PNG, JPG, GIF</small>
                    </div>

                    <!-- Sort Order -->
                    <div class="mb-4">
                        <label for="sort_order" class="block text-gray-700 dark:text-gray-300 text-sm font-bold mb-2">Urutan</label>
                        <input 
                            type="number" 
                            id="sort_order" 
                            name="sort_order" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md focus:outline-none focus:border-blue-500 @error('sort_order') border-red-500 @enderror"
                            value="{{ old('sort_order', $category->sort_order) }}"
                            min="0"
                        >
                        @error('sort_order')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Is Active -->
                    <div class="mb-6">
                        <label class="flex items-center">
                            <input 
                                type="checkbox" 
                                id="is_active" 
                                name="is_active" 
                                value="1" 
                                class="rounded"
                                {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                            >
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Aktif</span>
                        </label>
                    </div>

                    <!-- Buttons -->
                    <div class="flex gap-2">
                        <button 
                            type="submit" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Perbarui
                        </button>
                        <a 
                            href="{{ route('categories.index') }}" 
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                        >
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto-generate slug from name
        document.getElementById('name').addEventListener('keyup', function() {
            const name = this.value;
            const slug = name
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_]+/g, '-')
                .replace(/^-+|-+$/g, '');
            document.getElementById('slug').value = slug;
        });
    </script>
</x-app-layout>
