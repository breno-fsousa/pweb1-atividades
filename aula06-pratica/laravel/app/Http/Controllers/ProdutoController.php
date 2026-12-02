<?php

namespace App\Http\Controllers;

class ProdutoController extends Controller
{
    // Lista de produtos
    private function produtos(): array
    {
        return [
            [
                'id' => 1,
                'nome' => 'Queijo coalho',
                'preco' => 18.00,
                'categoria' => 'laticinios',
                'estoque' => 12
            ],
            [
                'id' => 2,
                'nome' => 'Doce de leite',
                'preco' => 15.00,
                'categoria' => 'doces',
                'estoque' => 0
            ],
            [
                'id' => 3,
                'nome' => 'Mel silvestre',
                'preco' => 25.00,
                'categoria' => 'mel',
                'estoque' => 8
            ],
            [
                'id' => 4,
                'nome' => 'Manteiga da terra',
                'preco' => 20.00,
                'categoria' => 'laticinios',
                'estoque' => 5
            ],
            [
                'id' => 5,
                'nome' => 'Rapadura',
                'preco' => 7.00,
                'categoria' => 'doces',
                'estoque' => 20
            ]
        ];
    }

    // Exibe todos os produtos
    public function index()
    {
        return view('produtos.index', [
            'produtos' => $this->produtos()
        ]);
    }

    // Exibe os detalhes de um produto
    public function show(int $id)
    {
        $produto = null;

        foreach ($this->produtos() as $item) {
            if ($item['id'] === $id) {
                $produto = $item;
                break;
            }
        }

        if ($produto === null) {
            abort(404);
        }

        return view('produtos.show', [
            'produto' => $produto
        ]);
    }

    // Exibe um produto em JSON
public function showJson(int $id)
{
    foreach ($this->produtos() as $produto) {
        if ($produto['id'] === $id) {
            return response()->json($produto, 200);
        }
    }

    return response()->json([
        'erro' => "Produto $id não encontrado"
    ], 404);
}

    // Filtra os produtos por categoria
    public function categoria(string $categoria)
    {
        $filtrados = array_filter(
            $this->produtos(),
            fn ($produto) => $produto['categoria'] === $categoria
        );

        if (empty($filtrados)) {
            abort(404);
        }

        return view('produtos.index', [
            'produtos' => array_values($filtrados)
        ]);
    }
}
