<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Busca os clientes no banco de dados
        $clientes = Cliente::paginate(10);

        // Retorna a view 'index' passando a variável $clientes para ela
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        // Retorna a view que criaremos no próximo passo
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        // 1. Validação de Segurança
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email',
            'cpf' => 'required|string|size:11|unique:clientes,cpf',
            'telefone' => 'nullable|string|max:20',
        ]);

        // 2. Salvamento Seguro (Graças ao $fillable no Model)
        Cliente::create($request->all());

        // 3. Redirecionamento com mensagem de sucesso
        return redirect()->route('clientes.index')->with('sucesso', 'Cliente cadastrado com segurança!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    // O Laravel já busca o Cliente no banco automaticamente pelo ID da URL (Route Model Binding)
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        // 1. Validação (A mesma do store, mas ignorando o e-mail/cpf do próprio cliente atual)
        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:clientes,email,' . $cliente->id,
            'cpf' => 'required|string|size:11|unique:clientes,cpf,' . $cliente->id,
            'telefone' => 'nullable|string|max:20',
        ]);

        // 2. Atualização Segura
        $cliente->update($request->all());

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        // 3. Exclusão
        $cliente->delete();

        return redirect()->route('clientes.index')->with('sucesso', 'Cliente excluído permanentemente!');
    }
}
