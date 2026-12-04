<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Conta Administrador
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@loja.pt',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        // Conta Cliente normal
        User::create([
            'name' => 'Cliente Teste',
            'email' => 'cliente@loja.pt',
            'password' => Hash::make('password123'),
            'is_admin' => false,
        ]);

        // Categorias
        $tshirts = Categoria::create([
            'nome' => 'T-Shirts',
            'descricao' => 'T-shirts casuais de algodão para o dia a dia.',
        ]);

        $casacos = Categoria::create([
            'nome' => 'Casacos',
            'descricao' => 'Casacos quentes e impermeáveis para o inverno.',
        ]);

        $calcas = Categoria::create([
            'nome' => 'Calças',
            'descricao' => 'Calças de ganga e chino de vários cortes.',
        ]);

        // Produtos
        Produto::create([
            'nome' => 'T-Shirt Básica Branca',
            'preco' => 14.99,
            'tamanho' => 'M',
            'cor' => 'Branco',
            'stock' => 25,
            'descricao' => 'T-shirt 100% algodão orgânico com corte regular.',
            'imagem' => 'https://placehold.co/600x400?text=T-Shirt+Branca',
            'categoria_id' => $tshirts->id,
        ]);

        Produto::create([
            'nome' => 'T-Shirt Oversize Preta',
            'preco' => 19.99,
            'tamanho' => 'L',
            'cor' => 'Preto',
            'stock' => 15,
            'descricao' => 'T-shirt larga de estilo urbano com gola reforçada.',
            'imagem' => 'https://placehold.co/600x400?text=T-Shirt+Preta',
            'categoria_id' => $tshirts->id,
        ]);

        Produto::create([
            'nome' => 'Casaco Corta-Vento',
            'preco' => 49.90,
            'tamanho' => 'L',
            'cor' => 'Azul Marinho',
            'stock' => 10,
            'descricao' => 'Casaco leve, resistente à chuva e ao vento.',
            'imagem' => 'https://placehold.co/600x400?text=Casaco+Corta-Vento',
            'categoria_id' => $casacos->id,
        ]);

        Produto::create([
            'nome' => 'Calças de Ganga Slim',
            'preco' => 39.99,
            'tamanho' => 'M',
            'cor' => 'Azul Claro',
            'stock' => 18,
            'descricao' => 'Calças de ganga elásticas e confortáveis.',
            'imagem' => 'https://placehold.co/600x400?text=Calcas+Ganga',
            'categoria_id' => $calcas->id,
        ]);
    }
}