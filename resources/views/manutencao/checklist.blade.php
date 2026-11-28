<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist — Vistoria Consultiva #{{ $agendamento->id }}</title>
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
            --danger: #dc2626;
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
            padding-bottom: 96px;
        }

        .topbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: #fff;
            padding: 16px 18px;
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: var(--shadow);
        }

        .topbar-inner {
            max-width: 920px;
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 18px;
            font-weight: 700;
        }

        .topbar-meta {
            font-size: 12px;
            color: #cbd5e1;
            margin-top: 2px;
        }

        .gps-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.14);
            color: #f8fafc;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
        }

        .container {
            max-width: 920px;
            margin: 16px auto 0;
            padding: 0 14px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--primary);
            font-weight: 600;
            font-size: 13px;
            text-decoration: none;
            margin-bottom: 12px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 14px;
            font-size: 14px;
        }

        .alert-ok {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #a7f3d0;
        }

        .alert-err {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid #fecaca;
        }

        .info-card, .cat-card, .foto-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-light);
        }

        .info-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            font-size: 13px;
        }

        @media (min-width: 640px) {
            .info-grid { grid-template-columns: repeat(2, 1fr); }
        }

        .cat-title {
            margin: 0 0 12px;
            font-size: 16px;
            font-weight: 700;
            color: #1e3a8a;
            padding-bottom: 8px;
            border-bottom: 2px solid #eff6ff;
        }

        .item-box {
            border: 1px solid var(--border-light);
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 12px;
            background: #f8fafc;
        }

        .item-box:last-child { margin-bottom: 0; }

        .item-nome {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 10px;
            color: var(--text);
        }

        .controls-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        @media (min-width: 640px) {
            .controls-row { grid-template-columns: 1fr 1fr; }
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

        select, textarea, input[type="text"] {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
        }

        textarea {
            min-height: 76px;
            resize: vertical;
        }

        select:focus, textarea:focus, input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.15);
        }

        .obs-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 10px;
            margin-bottom: 4px;
        }

        .obs-header label { margin: 0; }

        .btn-voz {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 36px;
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #93c5fd;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-voz.gravando {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
            animation: pulso 1.1s infinite;
        }

        @keyframes pulso {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.65; }
        }

        .voz-status {
            font-size: 12px;
            color: var(--muted);
            margin-top: 4px;
            min-height: 16px;
        }

        .foto-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 8px;
        }

        .btn-acao {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 44px;
            padding: 10px 14px;
            border-radius: 8px;
            border: 0;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            color: #fff;
        }

        .btn-camera { background: #0284c7; }
        .btn-galeria { background: #475569; }
        .btn-limpar {
            background: #e2e8f0;
            color: #0f172a;
            min-height: 34px;
            padding: 4px 10px;
            font-size: 12px;
        }

        .preview-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .preview-item {
            border: 1px solid var(--border-light);
            border-radius: 8px;
            overflow: hidden;
            background: #f8fafc;
        }

        .preview-item img {
            width: 100%;
            height: 92px;
            object-fit: cover;
            display: block;
        }

        .preview-legenda {
            padding: 4px 6px;
            font-size: 11px;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .footer-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-top: 1px solid var(--border);
            padding: 10px 14px;
            z-index: 30;
            box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.08);
        }

        .footer-inner {
            max-width: 920px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 10px;
        }

        .btn-rascunho { background: #334155; min-height: 46px; font-size: 14px; }
        .btn-finalizar { background: #059669; min-height: 46px; font-size: 14px; }
    </style>
</head>
<body>
    @php
        $vistoriaAtual = $agendamento->vistoria;
        $itensSalvos = collect($vistoriaAtual?->itens ?? [])->keyBy('item_checklist_id');
        $idx = 0;
    @endphp

    <header class="topbar">
        <div class="topbar-inner">
            <div>
                <h1>Vistoria Consultiva #{{ $agendamento->id }}</h1>
                <div class="topbar-meta">
                    {{ $agendamento->associado->nome ?? 'Associado #' . $agendamento->associado_id }} •
                    {{ \Carbon\Carbon::parse($agendamento->data_agendada)->format('d/m/Y') }}
                </div>
            </div>
            <div class="gps-pill" id="gpsStatus">📍 Obtendo GPS...</div>
        </div>
    </header>

    <main class="container">
        <a href="{{ route('manutencao.painel', ['data' => \Carbon\Carbon::parse($agendamento->data_agendada)->toDateString()]) }}" class="back-link">
            ← Voltar ao Painel
        </a>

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

        <div class="info-card">
            <div class="info-grid">
                <div><strong>Imóvel:</strong> {{ $agendamento->imovel->logradouro ?? '' }}, {{ $agendamento->imovel->numero ?? '' }}</div>
                <div><strong>Bairro / CEP:</strong> {{ $agendamento->imovel->bairro ?? '' }} — {{ $agendamento->imovel->cep ?? '' }}</div>
                <div><strong>Profissional:</strong> {{ $agendamento->profissional->nome ?? 'Profissional #' . ($agendamento->profissional_id ?? 1) }}</div>
                <div><strong>Status Atual:</strong> {{ $vistoriaAtual->status_relatorio ?? $agendamento->status }}</div>
            </div>
        </div>

        <form id="formVistoria" method="POST" action="{{ route('manutencao.vistoria.salvar', $agendamento) }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="profissional_id" value="{{ old('profissional_id', $agendamento->profissional_id ?? 1) }}">
            <input type="hidden" name="latitude" id="campoLatitude" value="{{ old('latitude') }}">
            <input type="hidden" name="longitude" id="campoLongitude" value="{{ old('longitude') }}">
            <input type="hidden" name="finalizar" id="campoFinalizar" value="0">

            @foreach($categorias as $categoria)
                <section class="cat-card">
                    <h2 class="cat-title">{{ $categoria->nome }}</h2>

                    @foreach($categoria->itens as $item)
                        @php
                            $salvo = $itensSalvos->get($item->id);
                            $sitAtual = old("itens.$idx.situacao", $salvo->situacao ?? 'conforme');
                            $sevAtual = (int) old("itens.$idx.severidade_aplicada", $salvo->severidade_aplicada ?? ($item->severidade_padrao ?? 3));
                            $obsAtual = old("itens.$idx.observacao_item", $salvo->observacao_item ?? '');
                            $campoObsId = "obs_item_{$item->id}_{$idx}";
                        @endphp

                        <div class="item-box">
                            <div class="item-nome">{{ $item->nome }}</div>
                            <input type="hidden" name="itens[{{ $idx }}][item_checklist_id]" value="{{ $item->id }}">

                            <div class="controls-row">
                                <div>
                                    <label for="sit_{{ $idx }}">Situação</label>
                                    <select id="sit_{{ $idx }}" name="itens[{{ $idx }}][situacao]">
                                        <option value="conforme" @selected($sitAtual === 'conforme')>Conforme</option>
                                        <option value="atencao" @selected($sitAtual === 'atencao')>Atenção</option>
                                        <option value="critico" @selected($sitAtual === 'critico')>Crítico</option>
                                        <option value="nao_aplica" @selected($sitAtual === 'nao_aplica')>Não se aplica</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="sev_{{ $idx }}">Severidade</label>
                                    <select id="sev_{{ $idx }}" name="itens[{{ $idx }}][severidade_aplicada]">
                                        <option value="1" @selected($sevAtual === 1)>1 - Risco de Segurança</option>
                                        <option value="2" @selected($sevAtual === 2)>2 - Risco de Estrutura</option>
                                        <option value="3" @selected($sevAtual === 3)>3 - Estético / Manutenção Leve</option>
                                    </select>
                                </div>
                            </div>

                            <div class="obs-header">
                                <label for="{{ $campoObsId }}">Observação técnica</label>
                                <button type="button" class="btn-voz" data-target="{{ $campoObsId }}" data-status="status_{{ $campoObsId }}">
                                    🎤 Falar
                                </button>
                            </div>
                            <textarea id="{{ $campoObsId }}" name="itens[{{ $idx }}][observacao_item]" placeholder="Digite ou toque em Falar para ditar...">{{ $obsAtual }}</textarea>
                            <div id="status_{{ $campoObsId }}" class="voz-status"></div>
                        </div>

                        @php $idx++; @endphp
                    @endforeach
                </section>
            @endforeach

            <section class="foto-card">
                <h2 class="cat-title">Fotos da Vistoria</h2>

                <input type="file" id="inputCamera" name="fotos[]" accept="image/*" capture="environment" multiple style="display:none;">
                <input type="file" id="inputGaleria" accept="image/*" multiple style="display:none;">

                <div class="foto-actions">
                    <button type="button" id="btnAbrirCamera" class="btn-acao btn-camera">📷 Tirar Foto</button>
                    <button type="button" id="btnAbrirGaleria" class="btn-acao btn-galeria">🖼️ Galeria</button>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-top:10px;">
                    <span id="contadorFotos" class="voz-status" style="margin:0;">Nenhuma foto nova selecionada.</span>
                    <button type="button" id="btnLimparFotos" class="btn-acao btn-limpar" style="display:none;">Limpar fotos</button>
                </div>

                <div id="previewNovasFotos" class="preview-grid"></div>

                @if(!empty($vistoriaAtual?->fotos) && $vistoriaAtual->fotos->isNotEmpty())
                    <label style="margin-top:14px;">Fotos já anexadas ({{ $vistoriaAtual->fotos->count() }})</label>
                    <div class="preview-grid">
                        @foreach($vistoriaAtual->fotos as $foto)
                            <div class="preview-item">
                                <img src="{{ asset('storage/' . $foto->caminho_arquivo) }}" alt="Foto vistoria">
                                <div class="preview-legenda">
                                    @if($foto->latitude && $foto->longitude)
                                        GPS: {{ number_format((float)$foto->latitude, 4) }}, {{ number_format((float)$foto->longitude, 4) }}
                                    @else
                                        Anexada
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="obs-header" style="margin-top:16px;">
                    <label for="observacoesGerais">Observações Gerais</label>
                    <button type="button" class="btn-voz" data-target="observacoesGerais" data-status="statusObservacoesGerais">
                        🎤 Falar
                    </button>
                </div>
                <textarea id="observacoesGerais" name="observacoes_gerais" placeholder="Resumo geral ou toque em Falar para ditar em locais de difícil acesso...">{{ old('observacoes_gerais', $vistoriaAtual->observacoes_gerais ?? '') }}</textarea>
                <div id="statusObservacoesGerais" class="voz-status"></div>
            </section>

            <div class="footer-bar">
                <div class="footer-inner">
                    <button type="submit" id="btnSalvarRascunho" class="btn-acao btn-rascunho">Salvar Rascunho</button>
                    <button type="submit" id="btnFinalizarRelatorio" class="btn-acao btn-finalizar">Finalizar e Gerar Relatório</button>
                </div>
            </div>
        </form>
    </main>

    <script>
        (function () {
            // 1. Geolocalizacao
            const gpsEl = document.getElementById('gpsStatus');
            const latInput = document.getElementById('campoLatitude');
            const lngInput = document.getElementById('campoLongitude');

            if ('geolocation' in navigator) {
                navigator.geolocation.getCurrentPosition(
                    function (pos) {
                        const lat = pos.coords.latitude.toFixed(6);
                        const lng = pos.coords.longitude.toFixed(6);
                        latInput.value = lat;
                        lngInput.value = lng;
                        if (gpsEl) gpsEl.textContent = '📍 GPS ativo (' + lat + ', ' + lng + ')';
                    },
                    function () {
                        if (gpsEl) gpsEl.textContent = '📍 GPS indisponível / sem permissão';
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 }
                );
            } else if (gpsEl) {
                gpsEl.textContent = '📍 GPS não suportado';
            }

            // 2. Finalizar vs Rascunho
            const form = document.getElementById('formVistoria');
            const campoFinalizar = document.getElementById('campoFinalizar');
            document.getElementById('btnSalvarRascunho')?.addEventListener('click', function () {
                campoFinalizar.value = '0';
            });
            document.getElementById('btnFinalizarRelatorio')?.addEventListener('click', function () {
                campoFinalizar.value = '1';
            });

            // 3. Fotos (Camera + Galeria combinadas em inputCamera para envio)
            const inputCamera = document.getElementById('inputCamera');
            const inputGaleria = document.getElementById('inputGaleria');
            const btnCamera = document.getElementById('btnAbrirCamera');
            const btnGaleria = document.getElementById('btnAbrirGaleria');
            const btnLimpar = document.getElementById('btnLimparFotos');
            const contadorFotos = document.getElementById('contadorFotos');
            const previewGrid = document.getElementById('previewNovasFotos');

            btnCamera?.addEventListener('click', function () {
                inputCamera.setAttribute('capture', 'environment');
                inputCamera.click();
            });

            btnGaleria?.addEventListener('click', function () {
                inputGaleria.value = '';
                inputGaleria.click();
            });

            function adicionarArquivos(listaArquivos) {
                if (!listaArquivos || listaArquivos.length === 0) return;
                const dt = new DataTransfer();
                Array.from(inputCamera.files || []).forEach(f => dt.items.add(f));
                Array.from(listaArquivos).forEach(f => {
                    if (f.type.startsWith('image/')) dt.items.add(f);
                });
                inputCamera.files = dt.files;
                renderizarPreview();
            }

            function renderizarPreview() {
                previewGrid.innerHTML = '';
                const files = Array.from(inputCamera.files || []);
                if (files.length === 0) {
                    contadorFotos.textContent = 'Nenhuma foto nova selecionada.';
                    btnLimpar.style.display = 'none';
                    return;
                }
                contadorFotos.textContent = files.length + ' foto(s) pronta(s) para envio.';
                btnLimpar.style.display = 'inline-flex';

                files.forEach(function (file) {
                    const card = document.createElement('div');
                    card.className = 'preview-item';

                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.alt = file.name;
                    img.onload = function () { URL.revokeObjectURL(img.src); };

                    const leg = document.createElement('div');
                    leg.className = 'preview-legenda';
                    leg.textContent = file.name;

                    card.appendChild(img);
                    card.appendChild(leg);
                    previewGrid.appendChild(card);
                });
            }

            inputCamera?.addEventListener('change', function () {
                renderizarPreview();
            });

            inputGaleria?.addEventListener('change', function () {
                adicionarArquivos(inputGaleria.files);
            });

            btnLimpar?.addEventListener('click', function () {
                inputCamera.value = '';
                inputGaleria.value = '';
                renderizarPreview();
            });

            // 4. Fala para texto (SpeechRecognition pt-BR)
            const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
            let reconhecimentoAtivo = null;
            let botaoAtivo = null;

            function pararReconhecimento() {
                if (reconhecimentoAtivo) {
                    try { reconhecimentoAtivo.stop(); } catch (e) {}
                    reconhecimentoAtivo = null;
                }
                if (botaoAtivo) {
                    botaoAtivo.classList.remove('gravando');
                    botaoAtivo.textContent = '🎤 Falar';
                    botaoAtivo = null;
                }
            }

            document.querySelectorAll('.btn-voz').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = btn.getAttribute('data-target');
                    const statusId = btn.getAttribute('data-status');
                    const campo = document.getElementById(targetId);
                    const statusEl = statusId ? document.getElementById(statusId) : null;

                    if (!SpeechRecognition) {
                        if (statusEl) statusEl.textContent = 'Reconhecimento de voz não suportado neste navegador/dispositivo.';
                        return;
                    }

                    if (botaoAtivo === btn) {
                        pararReconhecimento();
                        if (statusEl) statusEl.textContent = 'Gravação encerrada.';
                        return;
                    }

                    pararReconhecimento();

                    const rec = new SpeechRecognition();
                    rec.lang = 'pt-BR';
                    rec.interimResults = true;
                    rec.continuous = false;
                    rec.maxAlternatives = 1;

                    const textoBase = campo.value ? campo.value.trim() + ' ' : '';
                    botaoAtivo = btn;
                    reconhecimentoAtivo = rec;
                    btn.classList.add('gravando');
                    btn.textContent = '⏹️ Ouvindo...';
                    if (statusEl) statusEl.textContent = 'Fale agora com clareza...';

                    rec.onresult = function (event) {
                        let transcricao = '';
                        for (let i = event.resultIndex; i < event.results.length; i++) {
                            transcricao += event.results[i][0].transcript;
                        }
                        campo.value = (textoBase + transcricao).trim();
                        if (statusEl) statusEl.textContent = 'Transcrito: "' + transcricao.trim() + '"';
                    };

                    rec.onerror = function (event) {
                        if (statusEl) {
                            statusEl.textContent = event.error === 'not-allowed'
                                ? 'Permissão de microfone negada no navegador.'
                                : 'Não foi possível capturar a fala (' + event.error + '). Tente novamente.';
                        }
                    };

                    rec.onend = function () {
                        pararReconhecimento();
                    };

                    try {
                        rec.start();
                    } catch (e) {
                        pararReconhecimento();
                        if (statusEl) statusEl.textContent = 'Erro ao iniciar microfone.';
                    }
                });
            });

            if (form) {
                form.addEventListener('submit', function () {
                    pararReconhecimento();
                });
            }
        })();
    </script>
</body>
</html>