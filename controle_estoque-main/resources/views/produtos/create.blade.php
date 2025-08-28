@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Criar Produto</h1>

    <form action="{{ route('produtos.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" name="quantidade" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="unidade" class="form-label">Unidade</label>
            <input type="text" name="unidade" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
            <input type="number" name="estoque_minimo" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="preco" class="form-label">Preço (R$)</label>
            <input type="number" step="0.01" name="preco" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Criar Produto</button>
    </form>
</div>
@endsection