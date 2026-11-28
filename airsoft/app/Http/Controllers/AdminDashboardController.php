<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'players' => DB::table('players')->count(),
            'awaiting_payment' => DB::table('players')->where('registration_status', 'awaiting_payment')->count(),
            'registered' => DB::table('players')->where('registration_status', 'registered')->count(),
            'companies' => DB::table('companies')->count(),
            'active_companies' => DB::table('companies')->where('is_active', true)->count(),
            'pending_payments' => DB::table('payments')->where('status', 'pending')->count(),
            'paid_total' => DB::table('payments')->where('status', 'paid')->sum('amount'),
            'lessons' => DB::table('training_lessons')->count(),
            'teams' => DB::table('teams')->where('status', 'active')->count(),
            'events' => DB::table('events')->where('status', 'scheduled')->where('starts_at', '>=', now())->count(),
        ];

        $recentPlayers = DB::table('players')
            ->leftJoin('companies', 'companies.id', '=', 'players.company_id')
            ->select('players.id', 'players.name', 'players.email', 'players.registration_status', 'players.created_at', 'companies.name as company_name')
            ->latest('players.created_at')->limit(8)->get();

        $recentPayments = DB::table('payments')
            ->leftJoin('players', 'players.id', '=', 'payments.player_id')
            ->leftJoin('companies', 'companies.id', '=', 'payments.company_id')
            ->select('payments.uuid', 'payments.purpose', 'payments.amount', 'payments.status', 'payments.created_at', 'players.name as player_name', 'companies.name as company_name')
            ->latest('payments.created_at')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'recentPlayers', 'recentPayments'));
    }
}
