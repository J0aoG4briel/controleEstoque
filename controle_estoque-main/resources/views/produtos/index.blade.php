@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4 text-center">Lista de Produtos</h1>

    <a href="{{ route('produtos.create') }}" class="btn btn-primary mb-3">Novo Produto</a>

    @if (empty($produtos) || $produtos->isEmpty())
        <div class="alert alert-info" role="alert">
            Nenhum produto cadastrado. Clique em "Novo Produto" para adicionar um.
        </div>
    @else
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nome do Produto</th>
                    <th>Quantidade</th>
                    <th>Unidade</th>
                    <th>Estoque Mínimo</th>
                    <th>Status</th>
                    <th>Preço (R$)</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($produtos as $produto)
                    <tr>
                        <td>{{ $produto->nome }}</td>
                        <td>{{ $produto->quantidade }}</td>
                        <td>{{ $produto->unidade }}</td>
                        <td>{{ $produto->estoque_minimo }}</td>
                        <td>
                            @if ($produto->quantidade > $produto->estoque_minimo)
                                <span class="btn btn-sm btn-success">Em Estoque</span>
                            @else
                                <span class="btn btn-sm btn-danger">Fora de Estoque</span>
                            @endif
                        </td>
                        <td>{{ number_format($produto->preco, 2, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('produtos.edit', $produto->id) }}" class="btn btn-sm btn-primary">Editar</a>
                            <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection