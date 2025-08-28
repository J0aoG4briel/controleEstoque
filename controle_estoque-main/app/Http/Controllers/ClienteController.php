<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    // Exibir todos os clientes
    public function index()
    {
        $clientes = Cliente::with('produto')->get();
        
        \Log::info('Clientes carregados:', $clientes->toArray());
        
        return view('clientes.index', compact('clientes'));
    }

    // Exibir o formulário para criar um novo cliente
    public function create()
    {
        $produtos = Produto::all();
        return view('clientes.create', compact('produtos'));
    }

    // Armazenar um novo cliente no banco
    public function store(Request $request)
    {
        // Validar os dados
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'cpf' => 'required|string|size:11|unique:clientes,cpf',
            'produto_id' => 'required|exists:produtos,id',
            'quantidade_vendida' => 'required|integer|min:1',
        ], [
            'cpf.size' => 'O CPF deve ter exatamente 11 dígitos.',
            'cpf.required' => 'O CPF é obrigatório.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
            'nome.required' => 'O Nome é obrigatório.',
            'nome.max' => 'O Nome não pode ter mais de 255 caracteres.',
            'produto_id.required' => 'O Produto é obrigatório.',
            'produto_id.exists' => 'O Produto selecionado não existe.',
            'quantidade_vendida.required' => 'A Quantidade Vendida é obrigatória.',
            'quantidade_vendida.min' => 'A Quantidade Vendida deve ser pelo menos 1.',
        ]);
    
        \Log::info('Dados recebidos para criação do cliente:', $request->all());
    
        $produto = Produto::find($request->produto_id);
        if (!$produto) {
            \Log::error('Produto não encontrado:', ['produto_id' => $request->produto_id]);
            return redirect()->back()->withErrors(['produto_id' => 'Produto não encontrado!']);
        }
    
        if ($produto->quantidade < $request->quantidade_vendida) {
            \Log::warning('Estoque insuficiente:', [
                'produto_id' => $request->produto_id,
                'quantidade_em_estoque' => $produto->quantidade,
                'quantidade_vendida' => $request->quantidade_vendida
            ]);
            return redirect()->back()->withErrors(['quantidade_vendida' => 'Estoque insuficiente para este produto!']);
        }
    
        // Corrigir a criação do cliente
        $cliente = Cliente::create([
            'nome' => $request->nome,
            'cpf' => $request->cpf, // Usar o valor do request, não a regra de validação
            'produto_id' => $request->produto_id,
            'quantidade_vendida' => $request->quantidade_vendida,
        ]);
    
        $produto->quantidade -= $request->quantidade_vendida;
        $produto->save();
    
        \Log::info('Cliente criado com sucesso:', $cliente->toArray());
    
        return redirect()->route('clientes.index')->with('success', 'Cliente criado com sucesso!');
    }
    
    // Deletar um cliente
    public function destroy(Cliente $cliente)
    {
        // Reverter a quantidade no estoque
        $produto = Produto::find($cliente->produto_id);
        $produto->quantidade += $cliente->quantidade_vendida;
        $produto->save();

        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente excluído com sucesso!');
    }
}