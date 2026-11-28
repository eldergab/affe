# Airsoft AFFE — aplicação Laravel

Aplicação independente prevista para `airsoft.affe.com.br`, em Laravel 12 e PHP 8.2+.

## Instalação

1. Configure o domínio para apontar para a pasta `airsoft/public`.
2. Copie `.env.example` para `.env` e configure banco de dados, URL Multi Arena e segredo do webhook.
3. Execute `composer install --no-dev --optimize-autoloader`.
4. Execute `php artisan key:generate`.
5. Execute `php artisan migrate --force`.
6. Execute `php artisan config:cache` e `php artisan route:cache`.

## Primeiro acesso administrativo

Após executar as migrations, crie o primeiro administrador pelo terminal da aplicação:

```bash
php artisan tinker
```

No Tinker:

```php
\App\Models\User::create([
    'name' => 'Administrador AFFE',
    'email' => 'SEU_EMAIL',
    'password' => 'DEFINA_UMA_SENHA_FORTE',
    'role' => 'admin',
]);
```

Acesse `/admin/entrar`. Não cadastre senha real em arquivos versionados. O papel `admin` ou `manager` é necessário para o painel.

## Painel administrativo — primeira etapa

- Login administrativo com sessão regenerada, logout e limitação de tentativas.
- Middleware de autorização para os papéis `admin` e `manager`.
- Visão geral com participantes, empresas, pagamentos, aulas, equipes e eventos.
- Listas resumidas das inscrições e movimentações financeiras mais recentes.

## Regras de negócio iniciais

- Taxa individual de R$ 20,00 para o treinamento teórico de 10 aulas.
- Empresa com contribuição mínima de R$ 150,00 pode liberar colaboradores vinculados pelo código empresarial.
- A isenção só é aplicada quando a contribuição da empresa está confirmada e ativa.

## Integração Multi Arena — contrato a confirmar

O redirecionamento e o webhook são provisórios. Antes de receber pagamentos reais, confirmar com a Multi Arena os parâmetros aceitos, URL de retorno, formato do webhook, assinatura, estados de pagamento e política de reenvio. O webhook atual espera JSON com `reference`, `status`, `amount` e assinatura HMAC SHA-256 no cabeçalho `X-Multiarena-Signature`.

## Segurança e conformidade

A aplicação é uma base em desenvolvimento. Ainda requer testes automatizados, revisão de segurança, política de privacidade/LGPD, configuração de HTTPS, backups e validação das exigências legais e administrativas aplicáveis à prática de Airsoft. O sistema não representa certificação ou aprovação da Polícia Militar.
