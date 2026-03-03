<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use App\Models\Cliente; // Não esqueça de importar o model Cliente no topo da classe!


class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Eager Loading: Buscamos os produtos JÁ trazendo os dados dos clientes vinculados
        // Isso evita o problema de performance N+1
        $produtos = Produto::with('cliente')->paginate(10);

        return view('produtos.index', compact('produtos'));
    }


    public function create()
    {
        // Busca todos os clientes ordenados por nome.
        // Otimização Sênior: Buscamos apenas os campos 'id' e 'nome' para economizar memória RAM do servidor.
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome']);

        return view('produtos.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        // 1. Validação de Segurança
        $request->validate([
            // A regra 'exists:clientes,id' é VITAL. Ela vai no banco e verifica se o ID enviado realmente existe na tabela clientes.
            'cliente_id' => 'required|exists:clientes,id',
            'nome'       => 'required|string|max:255',
            'descricao'  => 'nullable|string',
            'preco'      => 'required|numeric|min:0', // min:0 impede preços negativos
        ]);

        // 2. Salvamento Seguro
        Produto::create($request->all());

        // 3. Redirecionamento (Ainda não criamos o index, mas já deixamos preparado)
        return redirect()->route('produtos.index')->with('sucesso', 'Produto cadastrado e vinculado ao cliente com segurança!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // O Route Model Binding já busca o Produto no banco pelo ID da URL
    public function edit(Produto $produto)
    {
        // Precisamos buscar os clientes novamente para montar o dropdown na tela de edição
        $clientes = Cliente::orderBy('nome')->get(['id', 'nome']);

        return view('produtos.edit', compact('produto', 'clientes'));
    }

    public function update(Request $request, Produto $produto)
    {
        // 1. Validação (A mesma do store, garantindo que o cliente_id existe)
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'nome'       => 'required|string|max:255',
            'descricao'  => 'nullable|string',
            'preco'      => 'required|numeric|min:0',
        ]);

        // 2. Atualização Segura
        $produto->update($request->all());

        return redirect()->route('produtos.index')->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        // 3. Exclusão
        $produto->delete();

        return redirect()->route('produtos.index')->with('sucesso', 'Produto excluído permanentemente!');
    }
}
