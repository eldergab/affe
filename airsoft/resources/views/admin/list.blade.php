<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $title }} | Airsoft AFFE</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#0b1220;color:#e5e7eb;font-family:Arial,sans-serif}.top{display:flex;justify-content:space-between;align-items:center;padding:18px max(20px,calc((100% - 1280px)/2));background:#111c2e;border-bottom:1px solid #26364d}.brand{font-weight:800;letter-spacing:1px}.brand span{color:#60a5fa}.top small{display:block;color:#94a3b8;margin-top:5px}.top a,.top button{color:#cbd5e1;text-decoration:none;background:transparent;border:1px solid #40516b;padding:9px 13px;border-radius:8px;cursor:pointer}.wrap{max-width:1280px;margin:28px auto;padding:0 20px}.nav{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:22px}.nav a{color:#bfdbfe;text-decoration:none;padding:9px 12px;border:1px solid #334155;border-radius:8px;font-size:13px}.nav a.active{background:#1d4ed8;border-color:#2563eb;color:white}.head{display:flex;justify-content:space-between;align-items:end;gap:18px;margin-bottom:18px}.head p{color:#94a3b8;margin:6px 0 0}.search{display:flex;gap:8px}.search input{min-width:260px;padding:11px;border:1px solid #40516b;background:#111c2e;color:white;border-radius:8px}.search button{padding:11px 16px;background:#2563eb;color:white;border:0;border-radius:8px;cursor:pointer}.panel{background:#121e30;border:1px solid #26364d;border-radius:14px;padding:14px;overflow-x:auto}table{width:100%;border-collapse:collapse;font-size:13px;white-space:nowrap}th{text-align:left;color:#94a3b8;font-weight:600}td,th{padding:13px 10px;border-bottom:1px solid #26364d}td{color:#dbeafe}.empty{color:#94a3b8;padding:24px;text-align:center}.pagination{display:flex;justify-content:space-between;align-items:center;color:#94a3b8;font-size:13px;margin-top:15px}.pagination a{color:#93c5fd;text-decoration:none;padding:7px 10px;border:1px solid #334155;border-radius:7px;margin-left:5px}@media(max-width:760px){.head{display:block}.search{margin-top:15px}.search input{min-width:0;width:100%}.top{padding:15px 20px}}
</style>
</head>
<body>
<header class="top"><div class="brand">AFFE <span>/ AIRSOFT</span><small>Central de gestão</small></div><form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Sair · {{ auth()->user()->name }}</button></form></header>
<main class="wrap">
<nav class="nav"><a href="{{ route('admin.dashboard') }}">Visão geral</a><a class="{{ request()->routeIs('admin.players') ? 'active' : '' }}" href="{{ route('admin.players') }}">Participantes</a><a class="{{ request()->routeIs('admin.companies') ? 'active' : '' }}" href="{{ route('admin.companies') }}">Empresas</a><a class="{{ request()->routeIs('admin.payments') ? 'active' : '' }}" href="{{ route('admin.payments') }}">Pagamentos</a></nav>
<div class="head"><div><h1>{{ $title }}</h1><p>{{ $description }}</p></div><form class="search" method="GET"><input type="search" name="q" value="{{ $search }}" placeholder="{{ $placeholder }}"><button type="submit">Buscar</button></form></div>
<section class="panel">
@if($rows->isEmpty())<div class="empty">Nenhum registro encontrado.</div>@else
<table><thead><tr>@foreach($columns as $label)<th>{{ $label }}</th>@endforeach</tr></thead><tbody>
@foreach($rows as $row)<tr>
@foreach($columns as $field => $label)
<td>
@if($field === 'payer'){{ $row->player_name ?: $row->company_name ?: '—' }}
@elseif($field === 'fee_exempt'){{ $row->fee_exempt ? 'Sim' : 'Não' }}
@elseif($field === 'is_active'){{ $row->is_active ? 'Sim' : 'Não' }}
@elseif($field === 'amount' || $field === 'contribution_amount'){{ number_format((float) $row->$field, 2, ',', '.') }}
@elseif($field === 'created_at' || $field === 'paid_at'){{ $row->$field ? \Illuminate\Support\Carbon::parse($row->$field)->format('d/m/Y H:i') : '—' }}
@else{{ $row->$field ?? '—' }}
@endif
</td>
@endforeach
</tr>@endforeach
</tbody></table>
<div class="pagination"><span>Exibindo {{ $rows->firstItem() }}–{{ $rows->lastItem() }} de {{ $rows->total() }}</span><span>@if($rows->previousPageUrl())<a href="{{ $rows->previousPageUrl() }}">Anterior</a>@endif @if($rows->nextPageUrl())<a href="{{ $rows->nextPageUrl() }}">Próxima</a>@endif</span></div>
@endif
</section>
</main></body></html>
