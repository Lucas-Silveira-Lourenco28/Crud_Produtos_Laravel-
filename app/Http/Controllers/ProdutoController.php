<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    // Listar produtos ativos
    public function index()
    {
        // Apenas produtos ativos (deleted_at = null)
        $produtos = Produto::whereNull('deleted_at')->get();
        return view('produtos.index', compact('produtos'));
    }


    // Formulário de criação
    public function create()
    {
        return view('produtos.create');
    }

    // Salvar novo produto
    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|max:30|unique:produtos,codigo',
            'descricao' => 'required|max:60',
        ]);

        Produto::create($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto criado com sucesso!');
    }

    // Formulário de edição
    public function edit($id)
    {
        $produto = Produto::findOrFail($id);
        return view('produtos.edit', compact('produto'));
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $request->validate([
            'codigo' => 'required|max:30|unique:produtos,codigo,' . $id,
            'descricao' => 'required|max:60',
        ]);


        $produto = Produto::findOrFail($id);
        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    // "Excluir" produto (soft delete)
    public function destroy($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete(); // apenas preenche o deleted_at

        return redirect()->route('produtos.index')->with('success', 'Produto desativado com sucesso!');
    }

    // Listar produtos desativados
    public function desativados()
    {
        // Apenas produtos com deleted_at preenchido
        $produtos = Produto::onlyTrashed()->get();
        return view('produtos.desativados', compact('produtos'));
    }

    

}
