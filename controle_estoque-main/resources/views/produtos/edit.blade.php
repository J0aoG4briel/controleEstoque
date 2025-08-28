@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Editar Produto</h1>

    <form action="{{ route('produtos.update', $produto->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" name="nome" class="form-control" value="{{ $produto->nome }}" required>
        </div>

        <div class="mb-3">
            <label for="quantidade" class="form-label">Quantidade</label>
            <input type="number" name="quantidade" class="form-control" value="{{ $produto->quantidade }}" required>
        </div>

        <div class="mb-3">
            <label for="unidade" class="form-label">Unidade</label>
            <input type="text" name="unidade" class="form-control" value="{{ $produto->unidade }}" required>
        </div>

        <div class="mb-3">
            <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
            <input type="number" name="estoque_minimo" class="form-control" value="{{ $produto->estoque_minimo }}" required>
        </div>

        <div class="mb-3">
            <label for="preco" class="form-label">Preço (R$)</label>
            <input type="number" step="0.01" name="preco" class="form-control" value="{{ $produto->preco }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Atualizar Produto</button>
    </form>
</div>
@endsection