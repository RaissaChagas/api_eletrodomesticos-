<?php

namespace App\Http\Controllers;

use App\Models\Estoque;
use Illuminate\Http\Request;

class EstoqueController extends Controller
{
    // Listar todos os produtos
    public function index()
    {
        $produtos = Estoque::all();
        return response()->json($produtos);
    }

    // Criar novo produto
    public function store(Request $request)
    {
        $request->validate([
            'nomeprod' => 'required|string|max:255',
            'marcaprod' => 'required|string|max:255',
            'descprod' => 'required|string',
            'qtdprod' => 'required|integer|min:0',
            'dtentradaprod' => 'required|date',
        ]);

        $produto = Estoque::create($request->all());
        return response()->json($produto, 201);
    }

    // Exibir um produto específico
    public function show($id)
    {
        $produto = Estoque::find($id);
        
        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }
        
        return response()->json($produto);
    }

    // Atualizar produto
    public function update(Request $request, $id)
    {
        $produto = Estoque::find($id);
        
        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }

        $request->validate([
            'nomeprod' => 'string|max:255',
            'marcaprod' => 'string|max:255',
            'descprod' => 'string',
            'qtdprod' => 'integer|min:0',
            'dtentradaprod' => 'date',
            'dtsaidaprod' => 'nullable|date',
        ]);

        $produto->update($request->all());
        return response()->json($produto);
    }

    // Deletar produto
    public function destroy($id)
    {
        $produto = Estoque::find($id);
        
        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }
        
        $produto->delete();
        return response()->json(['message' => 'Produto deletado com sucesso']);
    }

    // Registrar saída de produto
    public function registrarSaida($id, Request $request)
    {
        $produto = Estoque::find($id);
        
        if (!$produto) {
            return response()->json(['message' => 'Produto não encontrado'], 404);
        }

        $request->validate([
            'dtsaidaprod' => 'required|date',
        ]);

        $produto->update(['dtsaidaprod' => $request->dtsaidaprod]);
        return response()->json($produto);
    }
}