<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminManagementController extends Controller
{
    public function players(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $players = DB::table('players')
            ->leftJoin('companies', 'companies.id', '=', 'players.company_id')
            ->select(
                'players.id',
                'players.name',
                'players.email',
                'players.phone',
                'players.registration_type',
                'players.registration_status',
                'players.training_status',
                'players.fee_exempt',
                'players.created_at',
                'companies.name as company_name'
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('players.name', 'like', "%{$search}%")
                        ->orWhere('players.email', 'like', "%{$search}%")
                        ->orWhere('companies.name', 'like', "%{$search}%");
                });
            })
            ->latest('players.created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.list', [
            'title' => 'Participantes',
            'description' => 'Inscrições, vínculo empresarial e situação do treinamento.',
            'search' => $search,
            'placeholder' => 'Buscar por nome, e-mail ou empresa',
            'columns' => [
                'name' => 'Participante',
                'email' => 'E-mail',
                'phone' => 'Telefone',
                'company_name' => 'Empresa',
                'registration_status' => 'Inscrição',
                'training_status' => 'Treinamento',
                'fee_exempt' => 'Isento',
            ],
            'rows' => $players,
        ]);
    }

    public function companies(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $companies = DB::table('companies')
            ->select('companies.*')
            ->selectSub(
                DB::table('players')->selectRaw('count(*)')
                    ->whereColumn('players.company_id', 'companies.id'),
                'employees_count'
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('companies.name', 'like', "%{$search}%")
                        ->orWhere('companies.email', 'like', "%{$search}%")
                        ->orWhere('companies.public_code', 'like', "%{$search}%");
                });
            })
            ->latest('companies.created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.list', [
            'title' => 'Empresas parceiras',
            'description' => 'Contribuições, códigos de vínculo e colaboradores cadastrados.',
            'search' => $search,
            'placeholder' => 'Buscar por empresa, e-mail ou código',
            'columns' => [
                'name' => 'Empresa',
                'contact_name' => 'Responsável',
                'email' => 'E-mail',
                'public_code' => 'Código',
                'contribution_amount' => 'Contribuição (R$)',
                'contribution_status' => 'Pagamento',
                'is_active' => 'Ativa',
                'employees_count' => 'Colaboradores',
            ],
            'rows' => $companies,
        ]);
    }

    public function payments(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $payments = DB::table('payments')
            ->leftJoin('players', 'players.id', '=', 'payments.player_id')
            ->leftJoin('companies', 'companies.id', '=', 'payments.company_id')
            ->select(
                'payments.uuid',
                'payments.purpose',
                'payments.amount',
                'payments.status',
                'payments.provider_reference',
                'payments.created_at',
                'payments.paid_at',
                'players.name as player_name',
                'companies.name as company_name'
            )
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('players.name', 'like', "%{$search}%")
                        ->orWhere('companies.name', 'like', "%{$search}%")
                        ->orWhere('payments.uuid', 'like', "%{$search}%")
                        ->orWhere('payments.provider_reference', 'like', "%{$search}%");
                });
            })
            ->latest('payments.created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.list', [
            'title' => 'Pagamentos',
            'description' => 'Acompanhamento dos pagamentos registrados e retornos do provedor.',
            'search' => $search,
            'placeholder' => 'Buscar por participante, empresa ou referência',
            'columns' => [
                'payer' => 'Pagador',
                'purpose' => 'Finalidade',
                'amount' => 'Valor (R$)',
                'status' => 'Situação',
                'provider_reference' => 'Referência externa',
                'created_at' => 'Criado em',
                'paid_at' => 'Pago em',
            ],
            'rows' => $payments,
        ]);
    }
}
