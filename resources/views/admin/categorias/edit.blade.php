<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Categoria — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <main class="max-w-2xl mx-auto px-4 py-10">
        <div class="mb-6">
            <a href="{{ route('admin.categorias.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Voltar às categorias</a>
            <h1 class="text-2xl font-bold mt-2">Editar Categoria</h1>
        </div>

        <form action="{{ route('admin.categorias.update', $categoria) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                <input type="text" name="nome" value="{{ old('nome', $categoria->nome) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                @error('nome') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                <textarea name="descricao" rows="3" class="w-full rounded-lg border-gray-300 shadow-sm">{{ old('descricao', $categoria->descricao) }}</textarea>
                @error('descricao') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.categorias.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm">Cancelar</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">Atualizar</button>
            </div>
        </form>
    </main>
</body>
</html>