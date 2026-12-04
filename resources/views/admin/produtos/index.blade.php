<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Produtos — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('loja.index') }}" class="font-bold text-gray-900">Loja de Roupa</a>
                <a href="{{ route('admin.produtos.index') }}" class="text-sm font-semibold text-gray-900">Produtos</a>
                <a href="{{ route('admin.categorias.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Categorias</a>
            </div>
            <a href="{{ route('admin.produtos.create') }}" class="px-3.5 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">
                + Novo Produto
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <h1 class="text-2xl font-bold">Produtos</h1>

        @if(session('sucesso'))
            <div class="p-4 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                {{ session('sucesso') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="py-3 px-4">Produto</th>
                        <th class="py-3 px-4">Categoria</th>
                        <th class="py-3 px-4">Tam. / Cor</th>
                        <th class="py-3 px-4">Preço</th>
                        <th class="py-3 px-4">Stock</th>
                        <th class="py-3 px-4 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($produtos as $produto)
                        <tr>
                            <td class="py-3 px-4 font-semibold">{{ $produto->nome }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $produto->categoria->nome ?? '—' }}</td>
                            <td class="py-3 px-4 text-gray-600">{{ $produto->tamanho }} · {{ $produto->cor }}</td>
                            <td class="py-3 px-4 font-medium">{{ number_format($produto->preco, 2, ',', '.') }} €</td>
                            <td class="py-3 px-4">{{ $produto->stock }}</td>
                            <td class="py-3 px-4 text-right space-x-3">
                                <a href="{{ route('admin.produtos.edit', $produto) }}" class="text-blue-600 hover:underline font-medium">
                                    Editar
                                </a>
                                <form action="{{ route('admin.produtos.destroy', $produto) }}" method="POST" class="inline" onsubmit="return confirm('Eliminar este produto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 px-4 text-center text-gray-500">Nenhum produto registado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>