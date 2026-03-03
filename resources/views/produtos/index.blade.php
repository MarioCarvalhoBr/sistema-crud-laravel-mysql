@extends('layouts.app')

@section('conteudo')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Produtos Cadastrados</h2>
        <a href="{{ route('produtos.create') }}" class="btn btn-success"> + Novo Produto</a>
    </div>

    @if(session('sucesso'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sucesso') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th>Cliente Vinculado</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produtos as $produto)
                        <tr>
                            <td>{{ $produto->id }}</td>
                            <td>
                                <strong>{{ $produto->nome }}</strong><br>
                                <small class="text-muted">{{ $produto->descricao }}</small>
                            </td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="fa fa-user"></i> {{ $produto->cliente->nome }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-sm btn-outline-secondary">Editar</a>

                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalExcluirProd{{ $produto->id }}">
                                    Excluir
                                </button>

                                <div class="modal fade" id="modalExcluirProd{{ $produto->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Confirmar Exclusão</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                Deseja realmente excluir o produto <strong>{{ $produto->nome }}</strong>?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Sim, Excluir</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Nenhum produto cadastrado até o momento.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $produtos->links() }}
    </div>

@endsection
