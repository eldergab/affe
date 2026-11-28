<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manutenção Preventiva — Painel Operacional</title>
    <style>
        :root {
            --bg: #eef2f6;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --success: #047857;
            --success-bg: #ecfdf5;
            --danger: #b91c1c;
            --danger-bg: #fef2f2;
            --warning: #b45309;
            --warning-bg: #fffbeb;
            --info: #0369a1;
            --info-bg: #f0f9ff;
            --radius: 12px;
            --shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.45;
        }

        .topbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #fff;
            padding: 20px 28px;
            box-shadow: var(--shadow);
        }

        .topbar-inner {
            max-width: 1280px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .topbar p {
            margin: 4px 0 0;
            font-size: 13px;
            color: #cbd5e1;
        }

        .filtro-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.12);
            padding: 8px 12px;
            border-radius: 10px;
        }

        .filtro-bar label {
            margin: 0;
            font-size: 12px;
            color: #e2e8f0;
            font-weight: 600;
        }

        .filtro-bar input[type="date"] {
            width: auto;
            margin: 0;
            padding: 6px 10px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            background: #fff;
            color: var(--text);
            font-size: 13px;
        }

        .container {
            max-width: 1280px;
            margin: 24px auto;
            padding: 0 20px 40px;
        }

        .alert {
            padding: 14px 18px;
            border-radius: var(--radius);
            margin-bottom: 18px;
            font-size: 14px;
            border: 1px solid transparent;
        }

        .alert-ok {
            background: var(--success-bg);
            color: var(--success);
            border-color: #a7f3d0;
        }

        .alert-err {
            background: var(--danger-bg);
            color: var(--danger);
            border-color: #fecaca;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 18px 20px;
            box-shadow: var(--shadow);
            border-top: 4px solid var(--primary);
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .kpi-n1 { border-top-color: #dc2626; }
        .kpi-n2 { border-top-color: #d97706; }
        .kpi-n3 { border-top-color: #0284c7; }

        .kpi-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
            color: var(--muted);
        }

        .kpi-value {
            font-size: 30px;
            font-weight: 800;
            line-height: 1.1;
        }

        .kpi-sub {
            font-size: 12px;
            color: var(--muted);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            margin: 26px 0 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cap-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cap-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 14px 18px;
            box-shadow: var(--shadow);
            border-left: 5px solid #10b981;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .cap-card.alerta {
            border-left-color: #dc2626;
            background: #fffafa;
        }

        .cap-info {
            font-size: 14px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(360px, 1fr));
            gap: 20px;
            margin-top: 12px;
        }

        .card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 20px 22px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
        }

        .card h3 {
            margin: 0 0 14px;
            font-size: 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--border);
        }

        .row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .row-3 {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 12px;
        }

        label {
            display: block;
            margin-top: 10px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        input, select {
            width: 100%;
            padding: 9px 12px;
            margin-top: 5px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            color: var(--text);
            background: #fff;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 14px;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            border: 0;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            background: var(--primary);
            transition: background 0.15s, transform 0.05s;
        }

        .btn:hover { background: var(--primary-hover); }
        .btn:active { transform: translateY(1px); }

        .btn-green { background: #059669; }
        .btn-green:hover { background: #047857; }

        .btn-sm {
            padding: 6px 10px;
            font-size: 12px;
        }

        .table-wrap {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px 14px;
            text-align: left;
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        th {
            background: #f8fafc;
            color: #475569;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 700;
        }

        tr:last-child td { border-bottom: 0; }
        tr:hover td { background: #f8fafc; }

        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-agendado { background: var(--info-bg); color: var(--info); }
        .badge-andamento { background: var(--warning-bg); color: var(--warning); }
        .badge-concluido { background: var(--success-bg); color: var(--success); }
        .badge-bloqueado { background: var(--danger-bg); color: var(--danger); }

        .acoes { display: flex; flex-wrap: wrap; gap: 6px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <div>
                <h1>Manutenção Preventiva</h1>
                <p>Painel operacional consultivo — capacidade, rotas, imóveis e vistorias</p>
            </div>
            <form method="GET" class="filtro-bar">
                <label for="data_filtro">Data da agenda</label>
                <input id="data_filtro" type="date" name="data" value="{{ $dataFiltro }}">
                <button type="submit" class="btn btn-sm">Filtrar</button>
            </form>
        </div>
    </header>

    <main class="container">
        @if(session('status'))
            <div class="alert alert-ok">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-err">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <section class="kpi-grid">
            <div class="kpi-card kpi-n1">
                <span class="kpi-label">Nível 1 • Risco de Segurança</span>
                <span class="kpi-value">{{ $saudePatrimonio['risco_seguranca'] }}</span>
                <span class="kpi-sub">Ocorrências críticas ou em atenção</span>
            </div>
            <div class="kpi-card kpi-n2">
                <span class="kpi-label">Nível 2 • Risco de Estrutura</span>
                <span class="kpi-value">{{ $saudePatrimonio['risco_estrutura'] }}</span>
                <span class="kpi-sub">Infiltrações e danos estruturais</span>
            </div>
            <div class="kpi-card kpi-n3">
                <span class="kpi-label">Nível 3 • Manutenção Leve</span>
                <span class="kpi-value">{{ $saudePatrimonio['manutencao_leve'] }}</span>
                <span class="kpi-sub">Ajustes preventivos e estéticos</span>
            </div>
        </section>

        <h2 class="section-title">Capacidade dos Profissionais (Gatilho 80%)</h2>
        <div class="cap-list">
            @foreach($alertasCapacidade as $cap)
                <div class="cap-card {{ $cap['gatilho_80_atingido'] ? 'alerta' : '' }}">
                    <div class="cap-info">
                        <strong>{{ $cap['nome'] }}</strong> —
                        <span>{{ $cap['agendamentos_ativos'] }}/{{ $cap['capacidade_diaria'] }} visitas ({{ $cap['percentual_ocupacao'] }}%)</span>
                        @if($cap['gatilho_80_atingido'])
                            <span class="badge badge-bloqueado" style="margin-left:8px;">Alerta >= 80%</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('manutencao.rota.otimizar') }}">
                        @csrf
                        <input type="hidden" name="profissional_id" value="{{ $cap['profissional_id'] }}">
                        <input type="hidden" name="data_agendada" value="{{ $dataFiltro }}">
                        <button type="submit" class="btn btn-sm">Otimizar Rota do Dia</button>
                    </form>
                </div>
            @endforeach
        </div>

        <section class="form-grid">
            <div class="card">
                <h3>Novo Imóvel de Associado</h3>
                <form method="POST" action="{{ route('manutencao.imoveis.store') }}">
                    @csrf
                    <div class="row-2">
                        <div>
                            <label>Associado</label>
                            @if($associados->isNotEmpty())
                                <select name="associado_id" required>
                                    @foreach($associados as $assoc)
                                        <option value="{{ $assoc->id }}">{{ $assoc->rotulo }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="number" name="associado_id" value="1" required>
                            @endif
                        </div>
                        <div>
                            <label>CEP</label>
                            <input type="text" name="cep" placeholder="75124810" required>
                        </div>
                    </div>
                    <div class="row-2">
                        <div>
                            <label>Apelido / Referência</label>
                            <input type="text" name="apelido" placeholder="Ex.: Casa Principal">
                        </div>
                        <div>
                            <label>Bairro</label>
                            <input type="text" name="bairro" placeholder="Ex.: Centro">
                        </div>
                    </div>
                    <div class="row-3">
                        <div>
                            <label>Logradouro</label>
                            <input type="text" name="logradouro" placeholder="Rua / Avenida" required>
                        </div>
                        <div>
                            <label>Número</label>
                            <input type="text" name="numero" placeholder="123" required>
                        </div>
                        <div>
                            <label>UF</label>
                            <input type="text" name="uf" placeholder="GO" maxlength="2">
                        </div>
                    </div>
                    <label>Cidade</label>
                    <input type="text" name="cidade" placeholder="Ex.: Anápolis">
                    <button type="submit" class="btn" style="margin-top:16px;">Salvar Imóvel</button>
                </form>
            </div>

            <div class="card">
                <h3>Agendar Vistoria Preventiva</h3>
                <form method="POST" action="{{ route('manutencao.agendamentos.store') }}">
                    @csrf
                    <div class="row-2">
                        <div>
                            <label>Associado</label>
                            @if($associados->isNotEmpty())
                                <select name="associado_id" required>
                                    @foreach($associados as $assoc)
                                        <option value="{{ $assoc->id }}">{{ $assoc->rotulo }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="number" name="associado_id" value="1" required>
                            @endif
                        </div>
                        <div>
                            <label>Data Agendada</label>
                            <input type="date" name="data_agendada" value="{{ $dataFiltro }}" required>
                        </div>
                    </div>
                    <label>Imóvel Cadastrado</label>
                    <select name="imovel_id" required>
                        @foreach($imoveis as $imov)
                            <option value="{{ $imov->id }}">#{{ $imov->id }} — {{ $imov->logradouro }}, {{ $imov->numero }} (CEP {{ $imov->cep }})</option>
                        @endforeach
                    </select>
                    <label>Profissional</label>
                    <select name="profissional_id">
                        @foreach($profissionais as $prof)
                            <option value="{{ $prof->id }}">{{ $prof->nome }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-green" style="margin-top:16px;">Agendar Vistoria</button>
                </form>
            </div>
        </section>

        <h2 class="section-title">Rota e Visitas do Dia ({{ $dataFiltro }})</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Ordem</th>
                        <th>Associado</th>
                        <th>Endereço / CEP</th>
                        <th>Profissional</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agendamentosDia as $ag)
                        @php
                            $badgeClass = match($ag->status) {
                                'concluido' => 'badge-concluido',
                                'em_andamento' => 'badge-andamento',
                                'bloqueado_inadimplencia' => 'badge-bloqueado',
                                default => 'badge-agendado',
                            };
                        @endphp
                        <tr>
                            <td><strong>{{ $ag->ordem_rota ?? '-' }}</strong></td>
                            <td>{{ $ag->associado->nome ?? 'Associado #' . $ag->associado_id }}</td>
                            <td>{{ $ag->imovel->logradouro ?? '' }}, {{ $ag->imovel->numero ?? '' }} — CEP {{ $ag->imovel->cep ?? '' }}</td>
                            <td>{{ $ag->profissional->nome ?? 'Não definido' }}</td>
                            <td><span class="badge {{ $badgeClass }}">{{ $ag->status }}</span></td>
                            <td class="acoes">
                                <a href="{{ route('manutencao.vistoria.formulario', $ag) }}" class="btn btn-sm">Abrir Checklist</a>
                                @if($ag->vistoria)
                                    <a href="{{ route('manutencao.relatorio.show', $ag->vistoria) }}" class="btn btn-green btn-sm">Ver Relatório</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:var(--muted); padding:20px;">Nenhuma visita agendada para esta data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>