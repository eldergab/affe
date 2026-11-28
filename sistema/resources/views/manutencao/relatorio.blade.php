<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Relatório Técnico de Vistoria #{{ $vistoria->id }}</title>
    <style>
        :root {
            --bg: #eef2f6;
            --surface: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #cbd5e1;
            --border-light: #e2e8f0;
            --primary: #1d4ed8;
            --primary-hover: #1e40af;
            --success: #047857;
            --success-bg: #ecfdf5;
            --danger: #b91c1c;
            --danger-bg: #fef2f2;
            --warning: #b45309;
            --warning-bg: #fffbeb;
            --radius: 12px;
            --shadow: 0 3px 12px rgba(15, 23, 42, 0.06);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding-bottom: 36px;
        }

        .topbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #fff;
            padding: 18px 16px;
            box-shadow: var(--shadow);
        }

        .topbar-inner {
            max-width: 1020px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .topbar-sub {
            font-size: 13px;
            color: #cbd5e1;
            margin-top: 3px;
        }

        .actions-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 40px;
            padding: 8px 14px;
            border-radius: 8px;
            border: 0;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
            background: var(--primary);
        }

        .btn:hover { background: var(--primary-hover); }
        .btn-pdf { background: #334155; }
        .btn-pdf:hover { background: #1e293b; }
        .btn-wpp { background: #16a34a; }
        .btn-wpp:hover { background: #15803d; }
        .btn-copiar { background: #0284c7; }
        .btn-copiar:hover { background: #0369a1; }
        .btn-voltar { background: rgba(255, 255, 255, 0.16); border: 1px solid rgba(255,255,255,0.28); }
        .btn-voltar:hover { background: rgba(255, 255, 255, 0.25); }

        .container {
            max-width: 1020px;
            margin: 16px auto 0;
            padding: 0 14px;
        }

        .card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-light);
        }

        .card-title {
            margin: 0 0 12px;
            font-size: 16px;
            font-weight: 700;
            color: #1e3a8a;
            padding-bottom: 8px;
            border-bottom: 2px solid #eff6ff;
        }

        .meta-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            font-size: 13px;
        }

        @media (min-width: 640px) {
            .meta-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (min-width: 900px) {
            .meta-grid { grid-template-columns: repeat(3, 1fr); }
        }

        .resumo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 12px;
        }

        .sev-box {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid var(--border-light);
            background: #f8fafc;
        }

        .sev-box.sev-1 { border-left: 4px solid var(--danger); }
        .sev-box.sev-2 { border-left: 4px solid var(--warning); }
        .sev-box.sev-3 { border-left: 4px solid var(--primary); }

        .sev-num { font-size: 20px; font-weight: 800; }
        .sev-lbl { font-size: 12px; color: var(--muted); margin-top: 2px; }

        .wpp-box {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        @media (min-width: 640px) {
            .wpp-row { display: flex; gap: 10px; align-items: end; }
        }

        label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 4px;
        }

        input[type="text"], input[type="tel"], textarea {
            width: 100%;
            min-height: 42px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
        }

        textarea { min-height: 96px; resize: vertical; }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .badge-critico { background: var(--danger-bg); color: var(--danger); border: 1px solid #fecaca; }
        .badge-atencao { background: var(--warning-bg); color: var(--warning); border: 1px solid #fde68a; }
        .badge-conforme { background: var(--success-bg); color: var(--success); border: 1px solid #a7f3d0; }
        .badge-outro { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }

        /* Tabela no desktop, cards no celular */
        .tabela-desktop { display: none; }
        .cards-mobile { display: block; }

        @media (min-width: 769px) {
            .tabela-desktop { display: block; overflow-x: auto; }
            .cards-mobile { display: none; }
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid var(--border-light);
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f8fafc;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
        }

        .item-card-mobile {
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 10px;
            background: #f8fafc;
        }

        .item-card-mobile:last-child { margin-bottom: 0; }

        .item-topo {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-bottom: 6px;
        }

        .item-titulo {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .item-obs {
            font-size: 13px;
            color: #334155;
            white-space: pre-line;
        }

        .fotos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }

        .foto-card {
            border: 1px solid var(--border-light);
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
        }

        .foto-card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            display: block;
        }

        .foto-info {
            padding: 8px;
            font-size: 11px;
            color: var(--muted);
        }

        .feedback-copia {
            font-size: 12px;
            color: var(--success);
            font-weight: 600;
            min-height: 18px;
            margin-top: 6px;
        }

        @media print {
            body { background: #fff; padding-bottom: 0; }
            .topbar { background: #fff; color: #000; box-shadow: none; border-bottom: 2px solid #000; }
            .topbar-sub { color: #334155; }
            .actions-bar, .wpp-section, .btn-voltar { display: none !important; }
            .card { box-shadow: none; border: 1px solid #cbd5e1; break-inside: avoid; }
            .tabela-desktop { display: block !important; }
            .cards-mobile { display: none !important; }
        }
    </style>
</head>
<body>
    @php
        $ag = $vistoria->agendamento;
        $assoc = $ag?->associado;
        $imovel = $ag?->imovel;
        $prof = $vistoria->profissional ?? $ag?->profissional;
        $telefoneAssociado = preg_replace('/\D+/', '', (string) ($assoc->telefone ?? $assoc->celular ?? $assoc->whatsapp ?? ''));
        if ($telefoneAssociado && strlen($telefoneAssociado) <= 11 && !str_starts_with($telefoneAssociado, '55')) {
            $telefoneAssociado = '55' . $telefoneAssociado;
        }

        $criticosOuAtencao = $itensOrdenados->filter(fn($i) => in_array($i->situacao, ['critico', 'atencao'], true));
        $linhasResumo = [
            "*Relatório de Vistoria Preventiva #" . $vistoria->id . "*",
            "Imóvel: " . ($imovel->logradouro ?? 'Não informado') . ($imovel?->numero ? ', ' . $imovel->numero : '') . ($imovel?->bairro ? ' - ' . $imovel->bairro : ''),
            "Associado: " . ($assoc->nome ?? 'Associado #' . ($ag->associado_id ?? '-')),
            "Vistoriador: " . ($prof->nome ?? 'Profissional #' . ($vistoria->profissional_id ?? '-')),
            "Alertas (N1/N2/N3): " . ($resumoSeveridade[1] ?? 0) . " / " . ($resumoSeveridade[2] ?? 0) . " / " . ($resumoSeveridade[3] ?? 0),
        ];

        if ($criticosOuAtencao->isNotEmpty()) {
            $linhasResumo[] = "";
            $linhasResumo[] = "*Pontos de atenção / críticos:*";
            foreach ($criticosOuAtencao->take(8) as $it) {
                $nomeItem = $it->itemChecklist->nome ?? ('Item #' . $it->item_checklist_id);
                $sitLabel = strtoupper((string) $it->situacao);
                $obsCurta = $it->observacao_item ? ' — ' . \Illuminate\Support\Str::limit(trim($it->observacao_item), 90) : '';
                $linhasResumo[] = "• [N{$it->severidade_aplicada} | {$sitLabel}] {$nomeItem}{$obsCurta}";
            }
        }

        if (!empty($vistoria->observacoes_gerais)) {
            $linhasResumo[] = "";
            $linhasResumo[] = "*Observações gerais:* " . trim($vistoria->observacoes_gerais);
        }

        $linhasResumo[] = "";
        $linhasResumo[] = "Link do relatório: " . url()->current();
        $mensagemPadraoWpp = implode("\n", $linhasResumo);
    @endphp

    <header class="topbar">
        <div class="topbar-inner">
            <div>
                <h1>Relatório Técnico de Vistoria Preventiva #{{ $vistoria->id }}</h1>
                <div class="topbar-sub">
                    Status: <strong>{{ strtoupper((string) ($vistoria->status_relatorio ?? 'rascunho')) }}</strong>
                    @if($vistoria->finalizado_em)
                        • Finalizado em {{ \Carbon\Carbon::parse($vistoria->finalizado_em)->format('d/m/Y H:i') }}
                    @endif
                </div>
            </div>

            <div class="actions-bar">
                <a href="{{ route('manutencao.painel', ['data' => $ag?->data_agendada ? \Carbon\Carbon::parse($ag->data_agendada)->toDateString() : now()->toDateString()]) }}" class="btn btn-voltar">
                    ← Painel
                </a>
                <button type="button" onclick="window.print()" class="btn btn-pdf">
                    🖨️ Imprimir / Salvar PDF
                </button>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="card">
            <h2 class="card-title">Dados da Vistoria e Imóvel</h2>
            <div class="meta-grid">
                <div><strong>Vistoriador:</strong> {{ $prof->nome ?? 'Profissional #' . ($vistoria->profissional_id ?? '-') }}</div>
                <div><strong>Associado:</strong> {{ $assoc->nome ?? 'Associado #' . ($ag->associado_id ?? '-') }}</div>
                <div><strong>Data Agendada:</strong> {{ $ag?->data_agendada ? \Carbon\Carbon::parse($ag->data_agendada)->format('d/m/Y') : '-' }}</div>
                <div>
                    <strong>Imóvel:</strong>
                    {{ $imovel->logradouro ?? 'Não informado' }}{{ $imovel?->numero ? ', ' . $imovel->numero : '' }}
                </div>
                <div>
                    <strong>Bairro / CEP:</strong>
                    {{ $imovel->bairro ?? '-' }}{{ $imovel?->cep ? ' — ' . $imovel->cep : '' }}
                </div>
                <div><strong>Agendamento:</strong> #{{ $vistoria->agendamento_id }}</div>
            </div>

            <div class="resumo-grid">
                <div class="sev-box sev-1">
                    <div class="sev-num">{{ $resumoSeveridade[1] ?? 0 }}</div>
                    <div class="sev-lbl">N1 — Risco de Segurança</div>
                </div>
                <div class="sev-box sev-2">
                    <div class="sev-num">{{ $resumoSeveridade[2] ?? 0 }}</div>
                    <div class="sev-lbl">N2 — Risco de Estrutura</div>
                </div>
                <div class="sev-box sev-3">
                    <div class="sev-num">{{ $resumoSeveridade[3] ?? 0 }}</div>
                    <div class="sev-lbl">N3 — Estético / Manutenção Leve</div>
                </div>
            </div>
        </section>

        <section class="card wpp-section">
            <h2 class="card-title">Compartilhar com o Associado via WhatsApp</h2>
            <div class="wpp-box">
                <div>
                    <label for="wppTelefone">Telefone / WhatsApp do Associado (com DDD)</label>
                    <input type="tel" id="wppTelefone" value="{{ $telefoneAssociado }}" placeholder="Ex.: 62999999999">
                </div>

                <div>
                    <label for="wppMensagem">Resumo do Relatório para Envio</label>
                    <textarea id="wppMensagem">{{ $mensagemPadraoWpp }}</textarea>
                </div>

                <div class="actions-bar">
                    <button type="button" id="btnCopiarWpp" class="btn btn-copiar">📋 Copiar Texto</button>
                    <a id="btnAbrirWpp" href="https://wa.me/{{ $telefoneAssociado }}?text={{ urlencode($mensagemPadraoWpp) }}" target="_blank" rel="noopener noreferrer" class="btn btn-wpp">
                        💬 Enviar no WhatsApp
                    </a>
                </div>
                <div id="wppFeedback" class="feedback-copia"></div>
            </div>
        </section>

        <section class="card">
            <h2 class="card-title">Itens Verificados ({{ $itensOrdenados->count() }})</h2>

            <div class="tabela-desktop">
                <table>
                    <thead>
                        <tr>
                            <th>Severidade</th>
                            <th>Categoria</th>
                            <th>Item</th>
                            <th>Situação</th>
                            <th>Observação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($itensOrdenados as $item)
                            @php
                                $sit = strtolower((string) $item->situacao);
                                $badgeClass = match ($sit) {
                                    'critico' => 'badge-critico',
                                    'atencao' => 'badge-atencao',
                                    'conforme' => 'badge-conforme',
                                    default => 'badge-outro',
                                };
                            @endphp
                            <tr>
                                <td><strong>N{{ $item->severidade_aplicada }}</strong></td>
                                <td>{{ $item->itemChecklist->categoria->nome ?? '-' }}</td>
                                <td>{{ $item->itemChecklist->nome ?? 'Item #' . $item->item_checklist_id }}</td>
                                <td><span class="badge {{ $badgeClass }}">{{ strtoupper($sit) }}</span></td>
                                <td style="white-space: pre-line;">{{ $item->observacao_item ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Nenhum item registrado nesta vistoria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="cards-mobile">
                @forelse($itensOrdenados as $item)
                    @php
                        $sit = strtolower((string) $item->situacao);
                        $badgeClass = match ($sit) {
                            'critico' => 'badge-critico',
                            'atencao' => 'badge-atencao',
                            'conforme' => 'badge-conforme',
                            default => 'badge-outro',
                        };
                    @endphp
                    <div class="item-card-mobile">
                        <div class="item-topo">
                            <span><strong>Severidade N{{ $item->severidade_aplicada }}</strong> • {{ $item->itemChecklist->categoria->nome ?? 'Geral' }}</span>
                            <span class="badge {{ $badgeClass }}">{{ strtoupper($sit) }}</span>
                        </div>
                        <div class="item-titulo">{{ $item->itemChecklist->nome ?? 'Item #' . $item->item_checklist_id }}</div>
                        <div class="item-obs">{{ $item->observacao_item ?: 'Sem observações adicionais.' }}</div>
                    </div>
                @empty
                    <div class="item-card-mobile">Nenhum item registrado nesta vistoria.</div>
                @endforelse
            </div>
        </section>

        @if(!empty($vistoria->observacoes_gerais))
            <section class="card">
                <h2 class="card-title">Observações Gerais</h2>
                <div style="white-space: pre-line; font-size: 14px;">{{ $vistoria->observacoes_gerais }}</div>
            </section>
        @endif

        @if($vistoria->fotos && $vistoria->fotos->isNotEmpty())
            <section class="card">
                <h2 class="card-title">Fotos Registradas ({{ $vistoria->fotos->count() }})</h2>
                <div class="fotos-grid">
                    @foreach($vistoria->fotos as $foto)
                        <div class="foto-card">
                            <img src="{{ asset('storage/' . $foto->caminho_arquivo) }}" alt="Foto da vistoria">
                            <div class="foto-info">
                                @if($foto->latitude && $foto->longitude)
                                    <div>GPS: {{ number_format((float) $foto->latitude, 5) }}, {{ number_format((float) $foto->longitude, 5) }}</div>
                                @endif
                                @if($foto->capturado_em)
                                    <div>{{ \Carbon\Carbon::parse($foto->capturado_em)->format('d/m/Y H:i') }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <script>
        (function () {
            const telInput = document.getElementById('wppTelefone');
            const msgInput = document.getElementById('wppMensagem');
            const btnCopiar = document.getElementById('btnCopiarWpp');
            const btnAbrir = document.getElementById('btnAbrirWpp');
            const feedback = document.getElementById('wppFeedback');

            function atualizarLinkWpp() {
                let fone = (telInput?.value || '').replace(/\D+/g, '');
                if (fone.length > 0 && fone.length <= 11 && !fone.startsWith('55')) {
                    fone = '55' + fone;
                }
                const texto = encodeURIComponent(msgInput?.value || '');
                btnAbrir.href = fone
                    ? 'https://wa.me/' + fone + '?text=' + texto
                    : 'https://wa.me/?text=' + texto;
            }

            telInput?.addEventListener('input', atualizarLinkWpp);
            msgInput?.addEventListener('input', atualizarLinkWpp);
            atualizarLinkWpp();

            btnCopiar?.addEventListener('click', function () {
                const texto = msgInput?.value || '';
                if (!texto) return;

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(texto).then(function () {
                        if (feedback) feedback.textContent = 'Resumo copiado para a área de transferência!';
                    }).catch(function () {
                        msgInput.select();
                        document.execCommand('copy');
                        if (feedback) feedback.textContent = 'Resumo copiado!';
                    });
                } else {
                    msgInput.select();
                    document.execCommand('copy');
                    if (feedback) feedback.textContent = 'Resumo copiado!';
                }
            });
        })();
    </script>
</body>
</html>