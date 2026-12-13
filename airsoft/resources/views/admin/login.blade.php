<!doctype html>
<html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Acesso administrativo | Airsoft AFFE</title>
<style>
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#0b1220;color:#e5e7eb;font-family:Arial,sans-serif;padding:20px}.panel{width:min(420px,100%);background:#151f30;border:1px solid #29384d;border-radius:18px;padding:32px;box-shadow:0 20px 60px #0008}.tag{color:#60a5fa;font-weight:bold;letter-spacing:2px;font-size:12px}h1{margin:12px 0 8px}p{color:#9ca3af;line-height:1.5}label{display:block;margin:18px 0 7px;font-size:14px}input{width:100%;padding:13px;border-radius:9px;border:1px solid #40516b;background:#0b1220;color:white}button{width:100%;margin-top:22px;padding:14px;border:0;border-radius:9px;background:#2563eb;color:white;font-weight:bold;font-size:15px;cursor:pointer}.error{color:#fca5a5;font-size:13px;margin-top:6px}.back{display:inline-block;margin-top:20px;color:#93c5fd;text-decoration:none;font-size:13px}
</style></head><body><main class="panel"><div class="tag">AFFE • AIRSOFT</div><h1>Painel de comando</h1><p>Acesso restrito à administração e à gestão autorizada.</p>
@if($errors->any())<div class="error">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ route('admin.login.store') }}">@csrf
<label for="email">E-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username">
<label for="password">Senha</label><input id="password" name="password" type="password" required autocomplete="current-password">
<button type="submit">Entrar no painel</button></form><a class="back" href="{{ route('home') }}">← Voltar ao site</a></main></body></html>
