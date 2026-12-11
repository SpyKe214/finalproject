<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HypeSneaks - Marketplace de Sneakers</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    
    <!-- Navbar -->
    <nav class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center text-2xl font-black tracking-tighter text-blue-600">
                    HYPE<span class="text-gray-900">SNEAKS</span>
                </div>
                <div class="flex items-center">
                    @auth
                        <a href="{{ route('admin.products.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded mx-2 transition shadow-sm">
                            + Vender
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600 font-semibold mx-2">Mi Armario</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-semibold mx-2">Entrar</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded ml-2">Registrarse</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-blue-600 text-white py-16 px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold mb-4">El Marketplace Definitivo de Sneakers</h1>
        <p class="text-lg md:text-xl max-w-2xl mx-auto opacity-90">Compra y vende zapatillas exclusivas de forma segura y sin comisiones abusivas.</p>
    </div>

    <!-- Catálogo de Productos -->
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold mb-8">Últimas Novedades</h2>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    
                    <!-- AQUÍ ESTÁ EL CAMBIO DE LA IMAGEN -->
                    <div class="h-48 bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($product->image_path && $product->image_path !== 'default.png')
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-sm text-gray-500">Sin imagen</span>
                        @endif
                    </div>
                    
                    <div class="p-4">
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $product->brand }}</span>
                        <h3 class="text-lg font-bold text-gray-900 mt-1 truncate">{{ $product->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">Talla: {{ $product->size }} | {{ $product->condition }}</p>
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-xl font-black text-blue-600">{{ $product->price }} €</span>
                            <a href="{{ route('product.show', $product->id) }}" class="bg-gray-900 hover:bg-gray-800 text-white text-sm font-bold py-2 px-4 rounded transition">
                                Ver más
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center text-gray-500 py-8">
                    Aún no hay productos publicados. Sé el primero en vender.
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>