<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja de Roupa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('loja.index') }}" class="text-xl font-bold tracking-tight">Loja de Roupa</a>

            <div class="flex items-center gap-4 text-sm">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.produtos.index') }}" class="px-3 py-1.5 rounded bg-gray-900 text-white hover:bg-gray-800">
                            Painel Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-gray-900">{{ auth()->user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:underline">Sair</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900">Entrar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-gray-900 text-white hover:bg-gray-800">Registar</a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-8">
        <form method="GET" action="{{ route('loja.index') }}" class="bg-white p-4 rounded-lg shadow-sm mb-8 flex flex-wrap gap-3 items-center">
            <input
                type="text"
                name="pesquisa"
                value="{{ request('pesquisa') }}"
                placeholder="Pesquisar peça..."
                class="flex-1 min-w-[200px] rounded-md border-gray-300 shadow-sm"
            >

            <select name="categoria" class="rounded-md border-gray-300 shadow-sm">
                <option value="">Todas as categorias</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('categoria') === $cat->slug)>
                        {{ $cat->nome }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-md bg-gray-900 text-white hover:bg-gray-800">
                Filtrar
            </button>

            @if(request()->hasAny(['pesquisa', 'categoria']) && (request('pesquisa') || request('categoria')))
                <a href="{{ route('loja.index') }}" class="text-sm text-gray-600 hover:underline">Limpar</a>
            @endif
        </form>

        @if($produtos->isEmpty())
            <div class="bg-white p-8 rounded-lg text-center text-gray-600">
                Nenhum produto encontrado.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($produtos as $produto)
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden flex flex-col justify-between">
                        <div>
                            @if($produto->imagem)
                               <img src="{{ str_starts_with($produto->imagem, 'http') ? $produto->imagem : asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" class="w-full h-56 object-cover">
                            @else
                                <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500 text-sm">
                                    Sem imagem
                                </div>
                            @endif

                            <div class="p-4">
                                <span class="text-xs uppercase tracking-wide text-gray-500">
                                    {{ $produto->categoria?->nome ?? 'Sem categoria' }}
                                </span>
                                <h2 class="text-lg font-semibold mt-1">{{ $produto->nome }}</h2>
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ $produto->descricao }}</p>
                            </div>
                        </div>

                        <div class="px-4 pb-4 pt-2 flex items-center justify-between border-t border-gray-100">
                            <span class="text-lg font-bold">{{ number_format($produto->preco, 2, ',', '.') }} €</span>
                            <a href="{{ route('loja.show', $produto) }}" class="text-sm font-medium text-blue-600 hover:underline">
                                Ver detalhes
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $produtos->links() }}
            </div>
        @endif
    </main>
</body>
</html>