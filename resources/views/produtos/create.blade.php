@extends('layouts.app')

@section('conteudo')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Cadastrar Novo Produto</h4>
            </div>
            <div class="card-body">

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('produtos.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="cliente_id" class="form-label">Vincular a qual Cliente?</label>
                        <select name="cliente_id" id="cliente_id" class="form-select @error('cliente_id') is-invalid @enderror" required>
                            <option value="">-- Selecione um Cliente --</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ old('cliente_id') == $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome do Produto</label>
                        <input type="text" name="nome" id="nome" class="form-control @error('nome') is-invalid @enderror" value="{{ old('nome') }}" placeholder="Ex: Notebook Dell" required>
                    </div>

                    <div class="mb-3">
                        <label for="descricao" class="form-label">Descrição (Opcional)</label>
                        <textarea name="descricao" id="descricao" rows="3" class="form-control">{{ old('descricao') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="preco" class="form-label">Preço (R$)</label>
                        <input type="number" name="preco" id="preco" step="0.01" min="0" class="form-control @error('preco') is-invalid @enderror" value="{{ old('preco') }}" placeholder="99.90" required>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('produtos.index') }}" class="btn btn-secondary">Voltar</a>
                        <button type="submit" class="btn btn-success px-4">Salvar Produto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
