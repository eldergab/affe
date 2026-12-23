/**
 * ============================================================
 *  NATAL EM FAMÍLIA 🎄 — Amigo Secreto + Leilão de Presentes
 * ============================================================
 *  Servidor único: Node.js + Express + SQLite.
 *  O front-end (HTML/CSS/JS) é servido embutido abaixo.
 *
 *  COMO RODAR:
 *    1) npm init -y
 *    2) npm install express better-sqlite3 dotenv
 *    3) crie o arquivo .env (veja README) com:
 *         ADMIN_PASSWORD=suaSenhaForte
 *         WHATSAPP_TOKEN=...        (opcional em modo demo)
 *         WHATSAPP_PHONE_ID=...     (opcional em modo demo)
 *    4) node server.js
 *    5) abra http://localhost:3000
 *
 *  Sem WHATSAPP_TOKEN o sistema roda em "modo demonstração":
 *  o código de confirmação aparece no terminal do servidor.
 * ============================================================
 */

'use strict';

const express = require('express');
const Database = require('better-sqlite3');
const crypto = require('crypto');

const PORT = process.env.PORT || 3000;
const ADMIN_PASSWORD = process.env.ADMIN_PASSWORD || 'natal2026';
const WHATSAPP_TOKEN = process.env.WHATSAPP_TOKEN || '';
const WHATSAPP_PHONE_ID = process.env.WHATSAPP_PHONE_ID || '';

const MAX_CODE_ATTEMPTS = 5;
const CODE_TTL_MIN = 10;

// ------------------------------------------------------------
// Banco de dados
// ------------------------------------------------------------
const db = new Database('natal.sqlite');
db.pragma('journal_mode = WAL');

db.exec(`
CREATE TABLE IF NOT EXISTS participants (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  phone TEXT NOT NULL UNIQUE,
  description TEXT DEFAULT '',
  avatar TEXT DEFAULT '',
  coins INTEGER NOT NULL DEFAULT 1000,
  verified INTEGER NOT NULL DEFAULT 0,
  last_login TEXT
);
CREATE TABLE IF NOT EXISTS codes (
  participant_id INTEGER PRIMARY KEY,
  code_hash TEXT NOT NULL,
  expires_at INTEGER NOT NULL,
  attempts INTEGER NOT NULL DEFAULT 0
);
CREATE TABLE IF NOT EXISTS sessions (
  token TEXT PRIMARY KEY,
  participant_id INTEGER NOT NULL,
  created_at TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'user'
);
CREATE TABLE IF NOT EXISTS draw (
  giver_id INTEGER PRIMARY KEY,
  receiver_id INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS settings (
  key TEXT PRIMARY KEY,
  value TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS gifts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  owner_id INTEGER NOT NULL,
  name TEXT NOT NULL,
  description TEXT DEFAULT '',
  photo TEXT DEFAULT '',
  start_bid INTEGER NOT NULL,
  current_bid INTEGER,
  current_bidder INTEGER,
  ends_at INTEGER,
  closed INTEGER NOT NULL DEFAULT 0,
  winner_id INTEGER,
  created_at TEXT NOT NULL
);
CREATE TABLE IF NOT EXISTS bids (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  gift_id INTEGER NOT NULL,
  bidder_id INTEGER NOT NULL,
  amount INTEGER NOT NULL,
  created_at TEXT NOT NULL
);
`);

// Participantes (telefone no formato internacional +55)
const PARTICIPANTS = [
  ['Emerson', 5562920026981],
  ['Joyce', 5562998331774],
  ['Emily', 5562995436635],
  ['Joseph Isaac', 5562992257198],
  ['Thomas Charles', 5562993941558],
  ['Melanie', 5562993028659],
  ['Edna Silva', 5562999389827],
  ['Rafael Delgado', 5562999978298],
];

const insertP = db.prepare(
  'INSERT OR IGNORE INTO participants (name, phone) VALUES (?, ?)'
);
for (const [name, phone] of PARTICIPANTS) insertP.run(name, String(phone));

// ------------------------------------------------------------
// Utilidades
// ------------------------------------------------------------
const sha256 = (s) => crypto.createHash('sha256').update(s).digest('hex');
const now = () => Date.now();
const getSetting = (key) => {
  const r = db.prepare('SELECT value FROM settings WHERE key=?').get(key);
  return r ? r.value : null;
};
const setSetting = (key, value) =>
  db.prepare(
    'INSERT INTO settings (key,value) VALUES (?,?) ' +
      'ON CONFLICT(key) DO UPDATE SET value=excluded.value'
  ).run(key, String(value));

// ------------------------------------------------------------
// WhatsApp (API Cloud oficial) com fallback de demonstração
// ------------------------------------------------------------
async function sendWhatsAppCode(phone, code, name) {
  if (!WHATSAPP_TOKEN || !WHATSAPP_PHONE_ID) {
    console.log(`\n🎁 [DEMO] Código de ${name} (${phone}): ${code}\n`);
    return;
  }
  const url = `https://graph.facebook.com/v20.0/${WHATSAPP_PHONE_ID}/messages`;
  const body = {
    messaging_product: 'whatsapp',
    to: phone,
    type: 'template',
    template: {
      name: 'natal_codigo', // template aprovado na Meta: "{{1}} é seu código do Natal em Família."
      language: { code: 'pt_BR' },
      components: [
        { type: 'body', parameters: [{ type: 'text', text: code }] },
      ],
    },
  };
  const res = await fetch(url, {
    method: 'POST',
    headers: {
      Authorization: `Bearer ${WHATSAPP_TOKEN}`,
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(body),
  });
  if (!res.ok) {
    console.error('Erro WhatsApp:', res.status, await res.text());
    throw new Error('Falha ao enviar WhatsApp');
  }
}

// ------------------------------------------------------------
// App Express
// ------------------------------------------------------------
const app = express();
app.use(express.json({ limit: '2mb' }));

function authUser(req, res, next) {
  const token = (req.headers.authorization || '').replace('Bearer ', '');
  const s = db
    .prepare("SELECT * FROM sessions WHERE token=? AND role='user'")
    .get(token);
  if (!s) return res.status(401).json({ error: 'Faça login novamente.' });
  req.user = db.prepare('SELECT * FROM participants WHERE id=?').get(s.participant_id);
  next();
}
function authAdmin(req, res, next) {
  const token = (req.headers.authorization || '').replace('Bearer ', '');
  const s = db
    .prepare("SELECT * FROM sessions WHERE token=? AND role='admin'")
    .get(token);
  if (!s) return res.status(401).json({ error: 'Login de administrador necessário.' });
  next();
}

// ---------- Autenticação ----------
app.post('/api/login', async (req, res) => {
  const { participantId } = req.body;
  const p = db.prepare('SELECT * FROM participants WHERE id=?').get(participantId);
  if (!p) return res.status(404).json({ error: 'Participante não encontrado.' });

  const existing = db.prepare('SELECT * FROM codes WHERE participant_id=?').get(p.id);
  if (existing && existing.expires_at > now()) {
    return res.status(429).json({
      error: 'Um código já foi enviado. Aguarde alguns minutos antes de pedir outro.',
    });
  }
  const code = String(crypto.randomInt(100000, 999999));
  db.prepare(
    `INSERT INTO codes (participant_id, code_hash, expires_at, attempts)
     VALUES (?,?,?,0)
     ON CONFLICT(participant_id) DO UPDATE SET code_hash=excluded.code_hash,
       expires_at=excluded.expires_at, attempts=0`
  ).run(p.id, sha256(code), now() + CODE_TTL_MIN * 60000);
  try {
    await sendWhatsAppCode(p.phone, code, p.name);
  } catch (e) {
    return res.status(502).json({ error: e.message });
  }
  res.json({ ok: true, masked: maskPhone(p.phone) });
});

app.post('/api/verify', (req, res) => {
  const { participantId, code } = req.body;
  const p = db.prepare('SELECT * FROM participants WHERE id=?').get(participantId);
  const c = db.prepare('SELECT * FROM codes WHERE participant_id=?').get(participantId);
  if (!p || !c) return res.status(400).json({ error: 'Peça um novo código.' });
  if (c.expires_at < now()) return res.status(400).json({ error: 'Código expirado.' });
  if (c.attempts >= MAX_CODE_ATTEMPTS)
    return res.status(429).json({ error: 'Muitas tentativas. Peça um novo código.' });

  if (c.code_hash !== sha256(String(code).trim())) {
    db.prepare('UPDATE codes SET attempts=attempts+1 WHERE participant_id=?').run(p.id);
    return res.status(400).json({ error: 'Código incorreto.' });
  }
  db.prepare('DELETE FROM codes WHERE participant_id=?').run(p.id);
  db.prepare(
    'UPDATE participants SET verified=1, last_login=? WHERE id=?'
  ).run(new Date().toISOString(), p.id);
  const token = crypto.randomBytes(24).toString('hex');
  db.prepare('INSERT INTO sessions (token, participant_id, created_at) VALUES (?,?,?)').run(
    token, p.id, new Date().toISOString()
  );
  res.json({ ok: true, token });
});

function maskPhone(phone) {
  return '+55 (' + phone.slice(3, 5) + ') ' + phone.slice(5, 7) + '*****-**';
}

// ---------- Perfil e resultado ----------
app.get('/api/me', authUser, (req, res) => {
  const drawReleased = getSetting('draw_released') === '1';
  let receiver = null;
  if (drawReleased) {
    const d = db.prepare('SELECT receiver_id FROM draw WHERE giver_id=?').get(req.user.id);
    if (d) {
      const r = db.prepare('SELECT id,name,description,avatar FROM participants WHERE id=?').get(d.receiver_id);
      receiver = r || null;
    }
  }
  res.json({
    id: req.user.id,
    name: req.user.name,
    description: req.user.description,
    avatar: req.user.avatar,
    coins: req.user.coins,
    verified: !!req.user.verified,
    drawReleased,
    receiver,
    auctionEnabled: getSetting('auction_enabled') === '1',
  });
});

app.post('/api/profile', authUser, (req, res) => {
  const { description, avatar } = req.body;
  db.prepare('UPDATE participants SET description=?, avatar=? WHERE id=?').run(
    String(description || '').slice(0, 500),
    typeof avatar === 'string' && avatar.startsWith('data:image/') ? avatar.slice(0, 500000) : '',
    req.user.id
  );
  res.json({ ok: true });
});

// ---------- Leilão ----------
app.get('/api/gifts', authUser, (req, res) => {
  const gifts = db
    .prepare(
      `SELECT g.*, u.name AS owner_name, b.name AS bidder_name, w.name AS winner_name
       FROM gifts g
       JOIN participants u ON u.id=g.owner_id
       LEFT JOIN participants b ON b.id=g.current_bidder
       LEFT JOIN participants w ON w.id=g.winner_id
       ORDER BY g.id DESC`
    )
    .all();
  const mine = db.prepare('SELECT gift_id, amount FROM bids WHERE bidder_id=?').all(req.user.id);
  const myBids = {};
  for (const m of mine) myBids[m.gift_id] = m.amount;
  res.json({ gifts, myBids, coins: req.user.coins });
});

app.post('/api/gifts', authUser, (req, res) => {
  if (getSetting('auction_enabled') !== '1')
    return res.status(403).json({ error: 'O leilão ainda não foi liberado.' });
  const { name, description, photo, startBid, durationHours } = req.body;
  const bid = parseInt(startBid, 10);
  const dur = parseInt(durationHours, 10);
  if (!name || !bid || bid < 1 || !dur || dur < 1 || dur > 72)
    return res.status(400).json({ error: 'Dados do presente inválidos.' });
  db.prepare(
    `INSERT INTO gifts (owner_id, name, description, photo, start_bid, ends_at, created_at)
     VALUES (?,?,?,?,?,?,?)`
  ).run(
    req.user.id, name.slice(0, 120), String(description || '').slice(0, 500),
    typeof photo === 'string' && photo.startsWith('data:image/') ? photo.slice(0, 500000) : '',
    bid, now() + dur * 3600000, new Date().toISOString()
  );
  res.json({ ok: true });
});

app.post('/api/gifts/:id/bid', authUser, (req, res) => {
  const gift = db.prepare('SELECT * FROM gifts WHERE id=?').get(req.params.id);
  if (!gift) return res.status(404).json({ error: 'Presente não encontrado.' });
  if (gift.closed) return res.status(400).json({ error: 'Leilão encerrado.' });
  if (gift.ends_at && gift.ends_at < now())
    return res.status(400).json({ error: 'Tempo do leilão esgotado.' });
  if (gift.owner_id === req.user.id)
    return res.status(400).json({ error: 'Você não pode dar lance no seu próprio presente.' });

  const amount = parseInt(req.body.amount, 10);
  const min = (gift.current_bid || gift.start_bid) + 1;
  if (!amount || amount < min)
    return res.status(400).json({ error: `O lance precisa ser maior que ${min - 1}.` });
  if (amount > req.user.coins)
    return res.status(400).json({ error: 'Saldo de moedas insuficiente.' });

  const give = db.transaction(() => {
    // Devolve o lance reservado do maior lance anterior
    if (gift.current_bidder) {
      db.prepare('UPDATE participants SET coins=coins+? WHERE id=?').run(
        gift.current_bid, gift.current_bidder
      );
    }
    // Reserva as moedas do novo arrematante
    db.prepare('UPDATE participants SET coins=coins-? WHERE id=?').run(amount, req.user.id);
    db.prepare('UPDATE gifts SET current_bid=?, current_bidder=? WHERE id=?').run(
      amount, req.user.id, gift.id
    );
    db.prepare('INSERT INTO bids (gift_id, bidder_id, amount, created_at) VALUES (?,?,?,?)').run(
      gift.id, req.user.id, amount, new Date().toISOString()
    );
  });
  give();
  res.json({ ok: true });
});

app.get('/api/gifts/:id/bids', authUser, (req, res) => {
  const rows = db
    .prepare(
      `SELECT b.amount, b.created_at, p.name FROM bids b
       JOIN participants p ON p.id=b.bidder_id
       WHERE b.gift_id=? ORDER BY b.amount DESC, b.id DESC LIMIT 50`
    )
    .all(req.params.id);
  res.json({ bids: rows });
});

// ---------- Painel administrativo ----------
app.post('/api/admin/login', (req, res) => {
  if (String(req.body.password) !== ADMIN_PASSWORD)
    return res.status(401).json({ error: 'Senha incorreta.' });
  const token = crypto.randomBytes(24).toString('hex');
  db.prepare("INSERT INTO sessions (token, participant_id, created_at, role) VALUES (?,0,?,'admin')").run(
    token, new Date().toISOString()
  );
  res.json({ ok: true, token });
});

app.get('/api/admin/status', authAdmin, (req, res) => {
  const participants = db
    .prepare('SELECT id,name,verified,last_login,coins FROM participants ORDER BY id')
    .all();
  const gifts = db
    .prepare(
      `SELECT g.id,g.name,g.start_bid,g.current_bid,g.closed,g.ends_at,
              u.name AS owner_name, b.name AS bidder_name, w.name AS winner_name
       FROM gifts g
       JOIN participants u ON u.id=g.owner_id
       LEFT JOIN participants b ON b.id=g.current_bidder
       LEFT JOIN participants w ON w.id=g.winner_id
       ORDER BY g.id DESC`
    )
    .all();
  res.json({
    participants,
    gifts,
    drawDone: !!db.prepare('SELECT COUNT(*) c FROM draw').get().c,
    drawReleased: getSetting('draw_released') === '1',
    auctionEnabled: getSetting('auction_enabled') === '1',
  });
});

app.post('/api/admin/draw', authAdmin, (req, res) => {
  if (db.prepare('SELECT COUNT(*) c FROM draw').get().c > 0)
    return res.status(400).json({ error: 'O sorteio já foi realizado e não pode ser repetido.' });
  const ps = db.prepare('SELECT id FROM participants').all().map((p) => p.id);
  if (ps.length < 2) return res.status(400).json({ error: 'Participantes insuficientes.' });

  // Sorteio por derivação (derangement): ninguém tira a si próprio
  for (let attempt = 0; attempt < 1000; attempt++) {
    const recv = ps.slice().sort(() => crypto.randomInt(0, 2) - 0.5 + (crypto.randomInt(0, 2) ? 0.5 : -0.5));
    if (ps.every((id, i) => id !== recv[i])) {
      const tx = db.transaction(() => {
        db.prepare('DELETE FROM draw').run();
        const ins = db.prepare('INSERT INTO draw (giver_id, receiver_id) VALUES (?,?)');
        for (let i = 0; i < ps.length; i++) ins.run(ps[i], recv[i]);
      });
      tx();
      return res.json({ ok: true });
    }
  }
  res.status(500).json({ error: 'Não foi possível sortear, tente novamente.' });
});

app.post('/api/admin/release-draw', authAdmin, (req, res) => {
  if (!db.prepare('SELECT COUNT(*) c FROM draw').get().c)
    return res.status(400).json({ error: 'Realize o sorteio antes de liberar a revelação.' });
  setSetting('draw_released', '1');
  res.json({ ok: true });
});

app.post('/api/admin/auction', authAdmin, (req, res) => {
  setSetting('auction_enabled', req.body.enabled ? '1' : '0');
  res.json({ ok: true });
});

app.post('/api/admin/gifts/:id/close', authAdmin, (req, res) => {
  const gift = db.prepare('SELECT * FROM gifts WHERE id=?').get(req.params.id);
  if (!gift || gift.closed) return res.status(400).json({ error: 'Leilão já encerrado ou inexistente.' });
  db.prepare('UPDATE gifts SET closed=1, winner_id=? WHERE id=?').run(
    gift.current_bidder || null, gift.id
  );
  res.json({ ok: true, winner: gift.current_bidder || null });
});

// ------------------------------------------------------------
// Front-end (HTML + CSS + JS embutidos)
// ------------------------------------------------------------
const HTML = `<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>🎄 Natal em Família</title>
<style>
:root{--red:#c0392b;--green:#1e8449;--gold:#f1c40f;--bg:#0b3d2e;--card:#fffdf5}
*{box-sizing:border-box;margin:0;padding:0;font-family:'Segoe UI',sans-serif}
body{background:linear-gradient(160deg,#0b3d2e,#145a32,#0b3d2e);min-height:100vh;color:#fff;padding:16px}
.wrap{max-width:760px;margin:0 auto}
h1{text-align:center;font-size:1.7em;margin:12px 0 4px;text-shadow:2px 2px 4px rgba(0,0,0,.4)}
.sub{text-align:center;color:var(--gold);margin-bottom:20px;font-size:.95em}
.card{background:var(--card);color:#333;border-radius:14px;padding:18px;margin-bottom:16px;box-shadow:0 6px 18px rgba(0,0,0,.35)}
.card h2{color:var(--green);margin-bottom:10px;font-size:1.15em}
button{background:var(--red);color:#fff;border:0;border-radius:8px;padding:11px 18px;font-size:1em;cursor:pointer;width:100%;margin-top:8px}
button.green{background:var(--green)}button.gold{background:var(--gold);color:#5d4e00}
button:disabled{opacity:.5;cursor:not-allowed}
input,select,textarea{width:100%;padding:10px;border:1px solid #ccc;border-radius:8px;margin:6px 0 10px;font-size:1em}
select{background:#fff}
.row{display:flex;gap:10px;flex-wrap:wrap}.row>div{flex:1;min-width:140px}
.gift,.person{display:flex;gap:12px;align-items:center;background:#fff;border:1px solid #eee;border-radius:12px;padding:10px;margin-bottom:10px;color:#333}
.gift img,.person img,.avatar{width:64px;height:64px;border-radius:10px;object-fit:cover;background:#eee;flex-shrink:0}
.badge{display:inline-block;background:var(--gold);color:#5d4e00;border-radius:20px;padding:2px 10px;font-size:.8em;font-weight:bold}
.pill{display:inline-block;border-radius:20px;padding:2px 10px;font-size:.8em;font-weight:bold;color:#fff}
.ok{background:var(--green)}.no{background:#999}
.tabs{display:flex;gap:6px;margin-bottom:14px}
.tabs button{margin:0;padding:9px 6px;font-size:.85em}
.hidden{display:none}
.msg{padding:10px;border-radius:8px;margin:8px 0;font-size:.9em}
.err{background:#fdecea;color:#a93226}.info{background:#e8f6ef;color:#1e8449}
.big{font-size:1.6em;font-weight:bold;color:var(--red)}
.count{font-weight:bold;color:var(--red)}
footer{text-align:center;font-size:.8em;opacity:.7;margin:24px 0}
img.thumb{width:100%;max-height:180px;object-fit:cover;border-radius:10px;margin-bottom:8px}
.avatarBig{width:90px;height:90px;border-radius:50%;object-fit:cover;background:#eee}
</style>
</head>
<body>
<div class="wrap">
  <h1>🎄 Natal em Família</h1>
  <p class="sub">🎁 Amigo Secreto &nbsp;•&nbsp; 🔨 Leilão de Presentes</p>

  <!-- TELA DE ENTRADA -->
  <div id="loginScreen">
    <div class="card">
      <h2>1. Quem é você?</h2>
      <select id="who"></select>
      <button onclick="requestCode()">Enviar código pelo WhatsApp</button>
      <div id="loginMsg"></div>
    </div>
    <div class="card hidden" id="codeCard">
      <h2>2. Código de confirmação</h2>
      <p style="font-size:.9em">Enviamos um código de 6 dígitos para o WhatsApp <b id="masked"></b>.</p>
      <input id="code" inputmode="numeric" maxlength="6" placeholder="000000">
      <button class="green" onclick="verifyCode()">Confirmar entrada</button>
    </div>
    <div class="card">
      <h2>🔐 Administração</h2>
      <input type="password" id="adminPass" placeholder="Senha do administrador">
      <button class="gold" onclick="adminLogin()">Entrar no painel</button>
      <div id="adminMsg"></div>
    </div>
  </div>

  <!-- ÁREA DO PARTICIPANTE -->
  <div id="appScreen" class="hidden">
    <div class="tabs">
      <button class="green" onclick="tab('me')">Minha área</button>
      <button onclick="tab('gifts')">🔨 Leilão</button>
    </div>

    <div id="tabMe">
      <div class="card" style="text-align:center">
        <img id="meAvatar" class="avatarBig" alt="">
        <h2 id="meName"></h2>
        <p><span class="badge">🪙 <span id="meCoins"></span> moedas</span></p>
        <p id="meVerified" style="margin-top:6px"></p>
      </div>
      <div class="card">
        <h2>🎁 Meu Amigo Secreto</h2>
        <div id="drawBox"></div>
      </div>
      <div class="card">
        <h2>👤 Meu perfil</h2>
        <p style="font-size:.85em;color:#777">Foto (avatar) e uma pequena descrição sobre você.</p>
        <input type="file" id="avatarFile" accept="image/*" onchange="pickAvatar(this)">
        <textarea id="meDesc" rows="3" placeholder="Escreva algo divertido sobre você..."></textarea>
        <button class="green" onclick="saveProfile()">Salvar perfil</button>
        <div id="profMsg"></div>
      </div>
    </div>

    <div id="tabGifts" class="hidden">
      <div class="card" id="newGiftCard">
        <h2>🔨 Anunciar um presente</h2>
        <input id="gName" placeholder="Nome do presente">
        <textarea id="gDesc" rows="2" placeholder="Descrição"></textarea>
        <input type="file" id="gPhoto" accept="image/*" onchange="pickGiftPhoto(this)">
        <div class="row">
          <div><label>Lance inicial (moedas)</label><input id="gBid" type="number" min="1" value="50"></div>
          <div><label>Duração (horas)</label><input id="gDur" type="number" min="1" max="72" value="24"></div>
        </div>
        <button class="green" onclick="createGift()">Anunciar</button>
        <div id="giftMsg"></div>
      </div>
      <div id="giftList"></div>
    </div>
  </div>

  <!-- PAINEL ADMINISTRATIVO -->
  <div id="adminScreen" class="hidden">
    <div class="card">
      <h2>🛠️ Painel do Administrador</h2>
      <button class="gold" onclick="logoutAdmin()">Sair do painel</button>
      <div id="adminMsg2"></div>
    </div>
    <div class="card">
      <h2>🎄 Amigo Secreto</h2>
      <button onclick="doDraw()">🎯 Realizar sorteio</button>
      <button class="green" id="btnRelease" onclick="releaseDraw()">📢 Liberar revelação</button>
      <div class="msg info">O sorteio não pode ser repetido. O painel não exibe os pares.</div>
    </div>
    <div class="card">
      <h2>🔨 Leilão de Presentes</h2>
      <button class="green" onclick="setAuction(true)">Liberar leilão</button>
      <button onclick="setAuction(false)">Bloquear leilão</button>
    </div>
    <div class="card">
      <h2>👥 Participantes</h2>
      <div id="adminPeople"></div>
    </div>
    <div class="card">
      <h2>🎁 Presentes e vencedores</h2>
      <div id="adminGifts"></div>
    </div>
  </div>

  <footer>🎄 Natal em Família — moedas virtuais sem valor monetário 🎅</footer>
</div>

<script>
let TOKEN = localStorage.getItem('token') || '';
let ADMIN = sessionStorage.getItem('admin') || '';
let myAvatar = '', giftPhoto = '';
const $ = (id) => document.getElementById(id);
const hdr = () => ({ 'Authorization': 'Bearer ' + TOKEN, 'Content-Type': 'application/json' });
const ahdr = () => ({ 'Authorization': 'Bearer ' + ADMIN, 'Content-Type': 'application/json' });

async function api(url, opts = {}) {
  const r = await fetch(url, opts);
  const d = await r.json().catch(() => ({}));
  if (!r.ok) throw new Error(d.error || 'Erro inesperado');
  return d;
}

function show(el, yes) { $(el).classList.toggle('hidden', !yes); }
function msg(id, text, isErr) {
  $(id).innerHTML = text ? '<div class="msg ' + (isErr ? 'err' : 'info') + '">' + text + '</div>' : '';
}

// ---------- Entrada ----------
async function loadParticipants() {
  const r = await fetch('/api/participants').then(r => r.json());
  $('who').innerHTML = r.participants.map(p => '<option value="' + p.id + '">' + p.name + '</option>').join('');
}

async function requestCode() {
  msg('loginMsg', '');
  try {
    const d = await api('/api/login', { method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ participantId: +$('who').value }) });
    $('masked').textContent = d.masked;
    show('codeCard', true);
  } catch (e) { msg('loginMsg', e.message, true); }
}

async function verifyCode() {
  try {
    const d = await api('/api/verify', { method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ participantId: +$('who').value, code: $('code').value }) });
    TOKEN = d.token; localStorage.setItem('token', TOKEN);
    enterApp();
  } catch (e) { msg('loginMsg', e.message, true); }
}

// ---------- App ----------
async function loadMe() {
  const m = await api('/api/me', { headers: hdr() });
  $('meName').textContent = m.name;
  $('meCoins').textContent = m.coins;
  $('meDesc').value = m.description || '';
  $('meAvatar').src = m.avatar || '';
  $('meVerified').innerHTML = m.verified ? '<span class="pill ok">✔ WhatsApp confirmado</span>' : '';
  if (m.drawReleased && m.receiver) {
    $('drawBox').innerHTML = '<p style="font-size:.9em">Você tirou:</p><p class="big">🎉 ' + m.receiver.name + '</p>' +
      (m.receiver.avatar ? '<img class="avatarBig" src="' + m.receiver.avatar + '">' : '') +
      '<p style="font-size:.9em;margin-top:6px">' + (m.receiver.description || '') + '</p>';
  } else if (m.drawReleased) {
    $('drawBox').innerHTML = '<p>Aguardando o sorteio ficar disponível...</p>';
  } else {
    $('drawBox').innerHTML = '<p>🔒 O resultado será revelado quando o administrador liberar.</p>';
  }
  show('newGiftCard', m.auctionEnabled);
}

function tab(name) {
  show('tabMe', name === 'me'); show('tabGifts', name === 'gifts');
  if (name === 'gifts') loadGifts();
}

function pickAvatar(inp) {
  const f = inp.files[0]; if (!f) return;
  const rd = new FileReader();
  rd.onload = () => { myAvatar = rd.result; $('meAvatar').src = myAvatar; };
  rd.readAsDataURL(f);
}
function pickGiftPhoto(inp) {
  const f = inp.files[0]; if (!f) return;
  const rd = new FileReader();
  rd.onload = () => { giftPhoto = rd.result; };
  rd.readAsDataURL(f);
}

async function saveProfile() {
  try {
    await api('/api/profile', { method: 'POST', headers: hdr(),
      body: JSON.stringify({ description: $('meDesc').value, avatar: myAvatar }) });
    msg('profMsg', 'Perfil salvo! ✔');
    loadMe();
  } catch (e) { msg('profMsg', e.message, true); }
}

// ---------- Leilão ----------
async function loadGifts() {
  const d = await api('/api/gifts', { headers: hdr() });
  const boxes = d.gifts.map(g => {
    const ends = g.ends_at ? new Date(g.ends_at) : null;
    const closed = g.closed || (ends && ends.getTime() < Date.now());
    const myBid = d.myBids[g.id];
    return '<div class="gift" style="display:block">' +
      (g.photo ? '<img class="thumb" src="' + g.photo + '">' : '') +
      '<div class="row" style="align-items:center">' +
      '<div style="flex:2"><b>' + g.name + '</b><br><span style="font-size:.85em;color:#777">por ' + g.owner_name + '</span><br>' +
      '<span style="font-size:.9em">' + (g.description || '') + '</span></div>' +
      '<div style="flex:1;text-align:right"><span class="badge">🪙 ' + (g.current_bid || g.start_bid) + '</span><br>' +
      (g.current_bid ? '<small>por ' + g.bidder_name + '</small>' : '<small>lance inicial</small>') +
      (closed ? '<br><span class="pill no">Encerrado' + (g.winner_name ? ': ' + g.winner_name : '') + '</span>'
              : '<br><span class="count" data-ends="' + g.ends_at + '">⏳</span>') +
      (myBid ? '<br><small>Seu lance: ' + myBid + '</small>' : '') +
      '</div></div>' +
      (!closed && !myOwner(g) ? '<div class="row"><input type="number" id="bid' + g.id + '" placeholder="Lance (mín ' + ((g.current_bid || g.start_bid) + 1) + ')">' +
      '<button style="width:auto;margin-top:6px" onclick="bid(' + g.id + ')">Dar lance</button></div>' : '') +
      '<details style="margin-top:8px"><summary style="font-size:.85em;cursor:pointer">Histórico de lances</summary>' +
      '<div id="bids' + g.id + '" style="font-size:.85em;color:#555">Carregando...</div></details>' +
      '</div>';
  }).join('');
  $('giftList').innerHTML = boxes || '<div class="card"><p>Nenhum presente anunciado ainda.</p></div>';
  d.gifts.forEach(g => loadBids(g.id));
  tick();
}
function myOwner(g) { return false; } // dono vê a lista igual aos demais; lance é bloqueado no servidor

async function loadBids(id) {
  const d = await api('/api/gifts/' + id + '/bids', { headers: hdr() });
  const el = $('bids' + id);
  if (el) el.innerHTML = d.bids.length ? d.bids.map(b => '🪙 ' + b.amount + ' — ' + b.name).join('<br>') : 'Sem lances ainda.';
}

async function bid(id) {
  try {
    await api('/api/gifts/' + id + '/bid', { method: 'POST', headers: hdr(),
      body: JSON.stringify({ amount: +$('bid' + id).value }) });
    msg('giftMsg', 'Lance registrado! ✔');
    loadGifts(); loadMe();
  } catch (e) { msg('giftMsg', e.message, true); }
}

async function createGift() {
  try {
    await api('/api/gifts', { method: 'POST', headers: hdr(),
      body: JSON.stringify({ name: $('gName').value, description: $('gDesc').value,
        photo: giftPhoto, startBid: +$('gBid').value, durationHours: +$('gDur').value }) });
    msg('giftMsg', 'Presente anunciado! ✔');
    $('gName').value = ''; $('gDesc').value = ''; giftPhoto = '';
    loadGifts();
  } catch (e) { msg('giftMsg', e.message, true); }
}

setInterval(tick, 1000);
function tick() {
  document.querySelectorAll('[data-ends]').forEach(el => {
    const t = +el.dataset.ends - Date.now();
    el.textContent = t <= 0 ? '⏰ Encerrado' : '⏳ ' + fmt(t);
  });
}
function fmt(ms) {
  const s = Math.floor(ms / 1000), h = Math.floor(s / 3600), m = Math.floor(s % 3600 / 60), ss = s % 60;
  return (h ? h + 'h ' : '') + m + 'm ' + ss + 's';
}

// ---------- Admin ----------
async function adminLogin() {
  try {
    const d = await api('/api/admin/login', { method: 'POST', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ password: $('adminPass').value }) });
    ADMIN = d.token; sessionStorage.setItem('admin', ADMIN);
    enterAdmin();
  } catch (e) { msg('adminMsg', e.message, true); }
}

async function loadAdmin() {
  const d = await api('/api/admin/status', { headers: ahdr() });
  $('btnRelease').disabled = !d.drawDone || d.drawReleased;
  $('adminPeople').innerHTML = d.participants.map(p =>
    '<div class="person"><div style="flex:1"><b>' + p.name + '</b></div>' +
    '<span class="pill ' + (p.verified ? 'ok' : 'no') + '">' + (p.verified ? '✔ Confirmou' : '⏳ Pendente') + '</span>' +
    '<span class="badge">🪙 ' + p.coins + '</span></div>').join('');
  $('adminGifts').innerHTML = d.gifts.map(g =>
    '<div class="person"><div style="flex:1"><b>' + g.name + '</b> <small>(por ' + g.owner_name + ')</small><br>' +
    '<small>🪙 ' + (g.current_bid || g.start_bid) + (g.bidder_name ? ' — ' + g.bidder_name : '') + '</small></div>' +
    (g.closed ? '<span class="pill ' + (g.winner_name ? 'ok' : 'no') + '">' + (g.winner_name ? '🏆 ' + g.winner_name : 'Sem lances') + '</span>'
      : '<button style="width:auto;margin:0;padding:6px 10px" onclick="closeGift(' + g.id + ')">Encerrar</button>') +
    '</div>').join('') || '<p>Nenhum presente anunciado.</p>';
}

async function doDraw() {
  try { await api('/api/admin/draw', { method: 'POST', headers: ahdr() });
    msg('adminMsg2', 'Sorteio realizado! Agora libere a revelação.'); loadAdmin(); }
  catch (e) { msg('adminMsg2', e.message, true); }
}
async function releaseDraw() {
  try { await api('/api/admin/release-draw', { method: 'POST', headers: ahdr() });
    msg('adminMsg2', 'Revelação liberada! 🎉'); loadAdmin(); }
  catch (e) { msg('adminMsg2', e.message, true); }
}
async function setAuction(on) {
  try { await api('/api/admin/auction', { method: 'POST', headers: ahdr(), body: JSON.stringify({ enabled: on }) });
    msg('adminMsg2', on ? 'Leilão liberado! 🔨' : 'Leilão bloqueado.'); }
  catch (e) { msg('adminMsg2', e.message, true); }
}
async function closeGift(id) {
  try { await api('/api/admin/gifts/' + id + '/close', { method: 'POST', headers: ahdr() }); loadAdmin(); }
  catch (e) { msg('adminMsg2', e.message, true); }
}

function enterApp() {
  show('loginScreen', false); show('appScreen', true);
  loadMe();
}
function enterAdmin() {
  show('loginScreen', false); show('adminScreen', true);
  loadAdmin();
}

(async function init() {
  await loadParticipants().catch(() => {});
  if (ADMIN) enterAdmin();
  else if (TOKEN) { try { await api('/api/me', { headers: hdr() }); enterApp(); } catch (e) { TOKEN = ''; localStorage.removeItem('token'); } }
})();
</script>
</body>
</html>`;

// Endpoint público apenas com id/nome (sem telefones)
app.get('/api/participants', (req, res) => {
  res.json({
    participants: db.prepare('SELECT id, name FROM participants ORDER BY id').all(),
  });
});

app.get('/', (req, res) => res.type('html').send(HTML));

app.listen(PORT, () => {
  console.log(`🎄 Natal em Família rodando em http://localhost:${PORT}`);
  if (!WHATSAPP_TOKEN)
    console.log('⚠️  Modo demonstração: os códigos aparecem no terminal (configure WHATSAPP_TOKEN para envio real).');
});
