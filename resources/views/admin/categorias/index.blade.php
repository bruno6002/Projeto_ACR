<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerir Categorias — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('loja.index') }}" class="font-bold text-gray-900">Loja de Roupa</a>
                <a href="{{ route('admin.produtos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Produtos</a>
                <a href="{{ route('admin.categorias.index') }}" class="text-sm font-semibold text-gray-900">Categorias</a>
            </div>
            <a href="{{ route('admin.categorias.create') }}" class="px-3.5 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">
                + Nova Categoria
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
        <h1 class="text-2xl font-bold">Categorias</h1>

        @if(session('sucesso'))
            <div class="p-4 rounded-lg bg-green-100 text-green-800 text-sm font-medium">
                {{ session('sucesso') }}
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="py-3 px-4">Nome</th>
                        <th class="py-3 px-4">Descrição</th>
                        <th class="py-3 px-4">Produtos</th>
                        <th class="py-3 px-4 text-right">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm">
                    @forelse($categorias as $categoria)
    <tr>
        <td>{{ $categoria->nome }}</td>
        <td>{{ $categoria->slug }}</td>
        <td>{{ $categoria->descricao }}</td>
        <td>
            <a href="{{ route('admin.categorias.edit', $categoria) }}">Editar</a>
            <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit">Eliminar</button>
            </form>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4">Sem categorias registadas.</td>
    </tr>
@endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>