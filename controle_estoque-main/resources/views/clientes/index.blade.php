@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4 text-center">Lista de Clientes</h1>

        <a href="{{ route('clientes.create') }}" class="btn btn-primary mb-3">Criar Novo Cliente</a>

        @if ($clientes->isEmpty())
            <div class="alert alert-info" role="alert">
                Nenhum cliente cadastrado. Clique em "Criar Novo Cliente" para adicionar um.
            </div>
        @else
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Nome do Cliente</th>
                        <th>CPF</th>
                        <th>Produto</th>
                        <th>Quantidade Vendida</th>
                        <th>Quantidade em Estoque</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($clientes as $cliente)
                        <tr>
                            <td>{{ $cliente->nome }}</td>
                            <td>{{ $cliente->cpf }}</td>
                            <td>{{ $cliente->produto->nome ?? 'Produto não encontrado' }}</td>
                            <td>{{ $cliente->quantidade_vendida }}</td>
                            <td>{{ $cliente->produto->quantidade ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-primary">Editar</a>
                                <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" style="display:inline-block;">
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