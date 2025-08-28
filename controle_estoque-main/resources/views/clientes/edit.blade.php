    @extends('layouts.app')

    @section('content')
        <div class="container">
            <h1 class="mb-4">Editar Cliente</h1>

            <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nome" class="form-label">Nome do Cliente</label>
                    <input type="text" name="nome" id="nome" class="form-control" value="{{ $cliente->nome }}" required>
                </div>

                <div class="mb-3">
                    <label for="cpf" class="form-label">CPF</label>
                    <input type="text" name="cpf" id="cpf" class="form-control" value="{{ $cliente->cpf }}" required>
                </div>

                <div class="mb-3">
                    <label for="produto_id" class="form-label">Produto</label>
                    <select name="produto_id" id="produto_id" class="form-select" required>
                        @foreach ($produtos as $produto)
                            <option value="{{ $produto->id }}" {{ $produto->id == $cliente->produto_id ? 'selected' : '' }}>
                                {{ $produto->nome }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="quantidade_vendida" class="form-label">Quantidade Vendida</label>
                    <input type="number" name="quantidade_vendida" id="quantidade_vendida" class="form-control" value="{{ $cliente->quantidade_vendida }}" required>
                </div>

                <button type="submit" class="btn btn-primary">Atualizar</button>
            </form>
        </div>
    @endsection