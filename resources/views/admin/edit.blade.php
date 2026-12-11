<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Zapatilla: {{ $product->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Título del Producto</label>
                            <input type="text" name="title" value="{{ $product->title }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Descripción</label>
                            <textarea name="description" class="w-full border-gray-300 rounded-md shadow-sm" rows="4" required>{{ $product->description }}</textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Marca</label>
                                <input type="text" name="brand" value="{{ $product->brand }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Talla</label>
                                <input type="text" name="size" value="{{ $product->size }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Foto de la Zapatilla</label>
                            <p class="text-sm text-gray-500 mb-2">Deja este campo en blanco si quieres mantener la foto actual.</p>
                            <input type="file" name="image" class="w-full border-gray-300 rounded-md shadow-sm p-2 bg-white">
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Condición</label>
                                <select name="condition" class="w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="Nuevo" {{ $product->condition == 'Nuevo' ? 'selected' : '' }}>Nuevo</option>
                                    <option value="Usado" {{ $product->condition == 'Usado' ? 'selected' : '' }}>Usado</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-700 font-bold mb-2">Precio (€)</label>
                                <input type="number" step="0.01" name="price" value="{{ $product->price }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            </div>
                        </div>

                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('admin.dashboard') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Cancelar
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Actualizar Zapatilla
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>