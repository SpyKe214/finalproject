<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->title }} - HypeSneaks</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    
    <nav class="bg-white shadow mb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <a href="{{ route('home') }}" class="flex-shrink-0 flex items-center text-2xl font-black tracking-tighter text-blue-600">
                    HYPE<span class="text-gray-900">SNEAKS</span>
                </a>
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

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="md:flex">
                
                <!-- AQUÍ ESTÁ EL CAMBIO DE LA IMAGEN -->
                <div class="md:w-1/2 bg-gray-200 flex items-center justify-center min-h-[400px] overflow-hidden">
                    @if($product->image_path && $product->image_path !== 'default.png')
                        <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-gray-500">Imagen de {{ $product->title }} no disponible</span>
                    @endif
                </div>

                <div class="md:w-1/2 p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">{{ $product->brand }}</p>
                                <h1 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $product->title }}</h1>
                            </div>
                            <span class="text-3xl font-black text-blue-600">{{ $product->price }} €</span>
                        </div>

                        <div class="mt-6 flex space-x-6 border-t border-b border-gray-100 py-4">
                            <div>
                                <p class="text-sm text-gray-500">Talla</p>
                                <p class="font-bold text-lg">{{ $product->size }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Condición</p>
                                <p class="font-bold text-lg">{{ $product->condition }}</p>
                            </div>
                        </div>

                        <div class="mt-6">
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Descripción del vendedor</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-gray-600 font-bold">
                                {{ substr($product->user->name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-gray-500">Vendido por</p>
                                <p class="font-bold">{{ $product->user->name }}</p>
                            </div>
                        </div>

                        <div class="flex space-x-4">
                            <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition text-center">
                                Comprar Ahora
                            </button>
                            <button class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold py-3 px-4 rounded-lg transition border border-gray-300 text-center">
                                Enviar Mensaje
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>