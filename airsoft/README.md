# Airsoft AFFE — Laravel 12
Aplicação independente para o subdomínio `airsoft.affe.com.br`. Configure o document root para `airsoft/public`.

## Primeira entrega
- Cadastro individual com cobrança padrão de R$ 20,00.
- Cadastro de empresa com participação mínima de R$ 150,00.
- Código de empresa para identificar colaboradores; empresa ativa e com contribuição paga libera isenção da taxa individual.
- Redirecionamento à URL Multi Arena, retorno de status e webhook HMAC SHA-256 com conferência de UUID e valor.
- Banco inicial para empresas, jogadores, pagamentos, 10 aulas, progresso, equipes, histórico de vínculos, transferência, eventos, presença, documentos, ocorrências e auditoria.

## Instalação
1. Crie banco MariaDB exclusivo e configure o subdomínio para `airsoft/public`.
2. Na pasta `airsoft`: `composer install --no-dev --optimize-autoloader`.
3. Copie `.env.example` para `.env`; preencha banco e `MULTIARENA_WEBHOOK_SECRET`.
4. Execute `php artisan key:generate`, `php artisan migrate --force`.
5. Garanta escrita em `storage` e `bootstrap/cache`.

## Atenção: contrato Multi Arena
O adaptador atual redireciona para `MULTIARENA_PAYMENT_URL` com query string: `reference`, `amount`, `currency`, `description`, `return_url`, `webhook_url`. O webhook espera JSON com `reference`, `status`, `amount` e opcional `provider_reference`, assinado no cabeçalho `X-Multiarena-Signature` com HMAC-SHA256 do corpo bruto. **Este formato é provisório e precisa ser confirmado com a Multi Arena antes de receber pagamentos reais.**

## Segurança e próximos módulos
APP_DEBUG deve permanecer false. Não versionar .env/segredos. Pagamento nunca é confirmado pela URL de retorno, somente webhook autenticado. A primeira entrega ainda não contém painel administrativo, login, gestão operacional, aulas com conteúdo/avaliações, equipes/transferências, agenda, nem emissão de documentos; as tabelas base já estão preparadas. A isenção empresarial requer empresa ativa e contribuição paga mínima. Regras de idade, autorizações, equipamentos e exigências policiais/militares devem ser validadas juridicamente e com os órgãos competentes; este software não certifica conformidade regulatória.
