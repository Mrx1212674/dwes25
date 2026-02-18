<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Mi Lista de Deseos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    @if($wishlistProducts->isEmpty())
                        <div class="py-12 text-center">
                            <div class="mb-4 text-6xl">💔</div>
                            <h3 class="mb-2 text-2xl font-bold text-gray-800">Tu lista de deseos está vacía</h3>
                            <p class="mb-6 text-gray-600">Explora nuestros productos y guarda tus favoritos</p>
                            <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 text-white transition rounded-lg bg-primary-600 hover:bg-primary-700">
                                Explorar Productos
                            </a>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach($wishlistProducts as $product)
                                <x-product-card :product="$product" class="">
                                    <!-- Slot para botón de eliminar en esquina superior izquierda -->
                                    <x-slot name="topAction">
                                        <form action="{{ route('admin.wishlist.destroy', $product->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-2xl transition-transform hover:scale-125" title="Eliminar de favoritos">
                                                ❌
                                            </button>
                                        </form>
                                    </x-slot>

                                    <!-- Slot para acciones personalizadas en el footer -->
                                    <x-slot name="actions">
                                        <div class="flex gap-2">
                                            <form action="{{ route('cart.store') }}" method="POST" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <button type="submit" class="w-full px-4 py-2 text-white transition rounded-lg bg-primary-600 hover:bg-primary-700">
                                                    🛒 Añadir al Carrito
                                                </button>
                                            </form>
                                            <a href="{{ route('products.show', $product->id) }}" class="px-4 py-2 text-gray-700 transition bg-gray-200 rounded-lg hover:bg-gray-300">
                                                Ver
                                            </a>
                                        </div>
                                    </x-slot>
                                </x-product-card>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>