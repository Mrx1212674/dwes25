@extends('layouts.public')

@section('title', $product->name . ' - Mi Tienda')

@section('content')
    <div class="container px-6 py-8 mx-auto">
        <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
            <!-- Imagen del Producto -->
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <div class="flex items-center justify-center bg-gray-200 h-96">
                    <span class="text-8xl">📦</span>
                </div>
            </div>

            <!-- Información del Producto -->
            <div class="p-6 bg-white rounded-lg shadow-lg">
                <h1 class="mb-4 text-3xl font-bold text-gray-900">{{ $product->name }}</h1>
                <p class="mb-6 text-gray-600">{{ $product->description }}</p>

                <!-- Precio -->
                <div class="mb-6">
                    @if($product->offer)
                        <div class="flex items-baseline gap-3">
                            <span class="text-2xl text-gray-400 line-through">€{{ number_format($product->price, 2) }}</span>
                            <span class="text-4xl font-bold text-orange-600">€{{ number_format($product->final_price, 2) }}</span>
                        </div>
                        <p class="mt-2 text-sm text-orange-600">
                            ¡Ahorra €{{ number_format($product->price - $product->final_price, 2) }}!
                        </p>
                @else
                        <span class="text-4xl font-bold text-primary-600">€{{ number_format($product->price, 2) }}</span>
                @endif
            </div>

                <!-- Categoría -->
                @if($product->category)
                    <div class="mb-6">
                        <span class="text-sm text-gray-500">Categoría:</span>
                        <a href="{{ route('categories.show', $product->category->id) }}" 
                        class="px-3 py-1 ml-2 text-sm transition rounded-full bg-primary-100 text-primary-800 hover:bg-primary-200">
                            {{ $product->category->name }}
                        </a>
                    </div>
                @endif

                <!-- Oferta -->
                @if($product->offer)
                    <div class="mb-6">
                        <span class="text-sm text-gray-500">Oferta activa:</span>
                        <div class="mt-2">
                            <span class="inline-block px-3 py-1 text-sm text-orange-800 bg-orange-100 rounded-full">
                                🏷️ {{ $product->offer->name }} (-{{ $product->offer->discount_percentage }}%)
                            </span>
        </div>
    </div>
@endif

<!-- Botones de Acción -->
<div class="flex items-center space-x-4">
    <form action="{{ route('cart.store') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button type="submit" class="px-6 py-3 text-white transition rounded-lg bg-primary-600 hover:bg-primary-700">
            🛒 Añadir al Carrito
        </button>
    </form>

    <!-- Botón de Wishlist (solo para usuarios autenticados) -->
    @auth
        <form action="{{ route('admin.wishlist.store', $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="px-6 py-3 text-red-500 transition border-2 border-red-500 rounded-lg hover:bg-red-500 hover:text-white">
                ❤️ Guardar en Favoritos
            </button>
        </form>
    @endauth

    <a href="{{ route('products.index') }}" 
    class="px-6 py-3 text-gray-700 transition border border-gray-300 rounded-lg hover:bg-gray-100">
        ← Volver a Productos
    </a>
</div>
@endsection