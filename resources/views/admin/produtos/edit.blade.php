<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto — Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen">
    <main class="max-w-2xl mx-auto px-4 py-10">
        <div class="mb-6">
            <a href="{{ route('admin.produtos.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Voltar aos produtos</a>
            <h1 class="text-2xl font-bold mt-2">Editar Produto</h1>
        </div>

        <form action="{{ route('admin.produtos.update', $produto) }}" method="POST" class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome</label>
                <input type="text" name="nome" value="{{ old('nome', $produto->nome) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                @error('nome') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                <select name="categoria_id" required class="w-full rounded-lg border-gray-300 shadow-sm">
                    <option value="">Seleciona uma categoria</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                            {{ $categoria->nome }}
                        </option>
                    @endforeach
                </select>
                @error('categoria_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Preço (€)</label>
                    <input type="number" step="0.01" min="0" name="preco" value="{{ old('preco', $produto->preco) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                    @error('preco') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tamanho</label>
                    <input type="text" name="tamanho" value="{{ old('tamanho', $produto->tamanho) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                    @error('tamanho') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cor</label>
                    <input type="text" name="cor" value="{{ old('cor', $produto->cor) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                    @error('cor') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Stock</label>
                    <input type="number" min="0" name="stock" value="{{ old('stock', $produto->stock) }}" required class="w-full rounded-lg border-gray-300 shadow-sm">
                    @error('stock') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL da Imagem (opcional)</label>
                    <input type="text" name="imagem" value="{{ old('imagem', $produto->imagem) }}" class="w-full rounded-lg border-gray-300 shadow-sm">
                    @error('imagem') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                <textarea name="descricao" rows="3" required class="w-full rounded-lg border-gray-300 shadow-sm">{{ old('descricao', $produto->descricao) }}</textarea>
                @error('descricao') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.produtos.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm">Cancelar</a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-gray-900 text-white text-sm font-medium hover:bg-gray-800">Atualizar</button>
            </div>
        </form>
    </main>
</body>
</html>
