<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produto->nome }} — Loja de Roupa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('loja.index') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900">
                ← Voltar à loja
            </a>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.produtos.edit', $produto) }}" class="px-3 py-1.5 rounded-md bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">
                        Editar produto
                    </a>
                @endif
            @endauth
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">
            <div class="bg-gray-200 flex items-center justify-center min-h-80">
                <img
                    src="{{ $produto->imagem ? (str_starts_with($produto->imagem, 'http') ? $produto->imagem : asset('storage/' . $produto->imagem)) : 'https://placehold.co/600x400?text=Sem+Imagem' }}"
                    alt="{{ $produto->nome }}"
                    class="w-full h-full object-cover max-h-[28rem]"
                >
            </div>

            <div class="p-8 flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <p class="text-sm font-medium text-gray-500">
                        {{ $produto->categoria->nome ?? 'Sem categoria' }}
                    </p>
                    <h1 class="text-3xl font-bold text-gray-900">
                        {{ $produto->nome }}
                    </h1>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ number_format($produto->preco, 2, ',', '.') }} €
                    </p>
                    <p class="text-gray-600 leading-relaxed">
                        {{ $produto->descricao }}
                    </p>

                    <dl class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-100 text-sm">
                        <div>
                            <dt class="text-gray-500">Tamanho</dt>
                            <dd class="font-semibold text-gray-900 mt-0.5">{{ $produto->tamanho }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Cor</dt>
                            <dd class="font-semibold text-gray-900 mt-0.5">{{ $produto->cor }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-500">Stock</dt>
                            <dd class="font-semibold text-gray-900 mt-0.5">{{ $produto->stock }} un.</dd>
                        </div>
                    </dl>
                </div>

                <a href="{{ route('loja.index') }}" class="inline-flex justify-center items-center px-4 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Continuar a explorar
                </a>
            </div>
        </div>
    </main>
</body>
</html>