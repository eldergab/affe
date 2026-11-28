<?php

namespace App\Http\Controllers\Associacao;

use App\Http\Controllers\Controller;
use App\Models\Associado;
use App\Models\CategoriaAssociado;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssociadoController extends Controller
{
    
public function index(Request $request)
{
    $busca = $request->input('busca', '');
    $situacao = $request->input('situacao', '');

    $query = Associado::with('categoria');

    if ($busca !== '') {
        $query->where(function ($q) use ($busca) {
            $q->where('nome', 'like', "%{$busca}%")
              ->orWhere('matricula', 'like', "%{$busca}%");
        });
    }

    if ($situacao !== '') {
        $query->where('situacao', $situacao);
    }

    $associados = $query
        ->orderBy('nome')
        ->paginate(15)
        ->withQueryString();

    return view('associacao.associados.index', compact(
        'associados',
        'busca',
        'situacao'
    ));
}




    public function show(Associado $associado)
    {
        $associado->load([
            'categoria',
            'cobrancas.tipo',
            'cobrancas.pagamentos',
        ]);

        $cobrancasValidas = $associado->cobrancas
            ->where('status', '!=', 'cancelada');

        $totalCobrado = $cobrancasValidas->sum('valor');

        $totalPago = $cobrancasValidas->sum(function ($cobranca) {
            return $cobranca->pagamentos->sum('valor_pago');
        });

        $totalPendente = max(0, $totalCobrado - $totalPago);

        return view('associacao.associados.show', compact(
            'associado',
            'totalCobrado',
            'totalPago',
            'totalPendente'
        ));
    }
    public function create()
    {
        $categorias = CategoriaAssociado::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view('associacao.associados.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'matricula' => [
                'required',
                'string',
                'max:50',
                Rule::unique('associacao.associados', 'matricula'),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'data_ingresso' => ['required', 'date'],
            'categoria_id' => [
                'required',
                Rule::exists('associacao.categorias_associado', 'id'),
            ],
            'observacoes' => ['nullable', 'string'],
        ]);

        $dados['situacao'] = 'ativo';

        Associado::create($dados);

        return redirect()
            ->route('associacao.associados.index')
            ->with('status', 'Associado cadastrado com sucesso!');
    }

    public function edit(Associado $associado)
    {
        $categorias = CategoriaAssociado::orderBy('nome')->get();

        return view(
            'associacao.associados.edit',
            compact('associado', 'categorias')
        );
    }

    public function update(Request $request, Associado $associado)
    {
        $dados = $request->validate([
            'matricula' => [
                'required',
                'string',
                'max:50',
                Rule::unique('associacao.associados', 'matricula')
                    ->ignore($associado->id),
            ],
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'endereco' => ['nullable', 'string', 'max:255'],
            'data_ingresso' => ['required', 'date'],
            'categoria_id' => [
                'required',
                Rule::exists('associacao.categorias_associado', 'id'),
            ],
            'observacoes' => ['nullable', 'string'],
        ]);

        $associado->update($dados);

        return redirect()
            ->route('associacao.associados.index')
            ->with('status', 'Cadastro atualizado com sucesso!');
    }

    public function desligar(Associado $associado)
    {
        $associado->update([
            'situacao' => 'desligado',
            'data_desligamento' => now()->toDateString(),
        ]);

        return redirect()
            ->route('associacao.associados.index')
            ->with('status', 'Associado desligado com sucesso!');
    }

    public function reativar(Associado $associado)
    {
        $associado->update([
            'situacao' => 'ativo',
            'data_desligamento' => null,
        ]);

        return redirect()
            ->route('associacao.associados.index')
            ->with('status', 'Associado reativado com sucesso!');
    }
}

