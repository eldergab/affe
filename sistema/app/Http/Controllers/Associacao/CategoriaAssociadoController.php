<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Models\CategoriaAssociado;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaAssociadoController extends Controller
{
    public function index()
    {
        $categorias = CategoriaAssociado::orderBy('nome')->paginate(15);

        return view('associacao.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('associacao.categorias.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255', 'unique:associacao.categorias_associado,nome'],
            'valor_mensalidade' => ['required', 'numeric', 'min:0'],
            'isenta' => ['nullable', 'boolean'],
        ]);

        $dados['isenta'] = $request->boolean('isenta');
        $dados['ativo'] = true;

        CategoriaAssociado::create($dados);

        return redirect()
            ->route('associacao.categorias.index')
            ->with('status', 'Categoria cadastrada com sucesso!');
    }

    public function edit(CategoriaAssociado $categoria)
    {
        return view('associacao.categorias.edit', compact('categoria'));
    }

    public function update(Request $request, CategoriaAssociado $categoria)
    {
        $dados = $request->validate([
            'nome' => [
                'required',
                'string',
                'max:255',
                Rule::unique('associacao.categorias_associado', 'nome')
                    ->ignore($categoria->id),
            ],
            'valor_mensalidade' => ['required', 'numeric', 'min:0'],
            'isenta' => ['nullable', 'boolean'],
        ]);

        $dados['isenta'] = $request->boolean('isenta');

        $categoria->update($dados);

        return redirect()
            ->route('associacao.categorias.index')
            ->with('status', 'Categoria atualizada com sucesso!');
    }

    public function alternarStatus(CategoriaAssociado $categoria)
    {
        $categoria->update([
            'ativo' => !$categoria->ativo,
        ]);

        return redirect()
            ->route('associacao.categorias.index')
            ->with('status', 'Situação da categoria atualizada!');
    }
}