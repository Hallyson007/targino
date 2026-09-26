# Targino Tur — Sistema de Gestão (reformulado)

Reformulação completa do sistema: visual novo (inspirado no MAPOS), bugs de
PHP/JS/CSS corrigidos e banco de dados consistente com o código.

## O que foi corrigido

- **Login/cadastro não funcionavam de verdade.** `index.php` enviava o
  formulário para `database.php` (arquivo que não existia) e o cadastro era
  só simulado em `localStorage`. Agora existem `login.php`, `register.php` e
  `logout.php` reais, com sessão PHP e senha com `password_hash`/`password_verify`.
- **Banco de dados incompatível com o código.** O `.sql` original criava um
  esquema (viagens ligadas a `destinos`, `reservas`, `pagamentos`...) que as
  páginas PHP nunca usavam — elas esperavam colunas como `viagens.cliente`,
  `viagens.destino`, `viagens.data_hora`. Criei um novo `database/targino_tur.sql`
  com um esquema único e coerente, usado por todas as páginas.
- **Dashboard "solto".** O JS chamava `includes/functions.php?action=...`,
  que só tem definições de função (nunca retornava nada). Agora o JS chama os
  endpoints reais em `/api`, protegidos por sessão.
- **`api_remover_cliente.php` e o formulário de viagem usavam colunas
  diferentes** (`viagens.cliente_id` vs `viagens.cliente` como texto). Unifiquei
  em `viagens.cliente_id` (chave estrangeira de verdade).
- **Cadastro de cliente redirecionava para a tela de login** depois de salvar.
  Agora redireciona para o dashboard.
- **CSS duplicado/inconsistente** entre `style.css` e `login_styles.css` (cores,
  espaçamentos e classes divergentes). Reescrevi os dois com as mesmas
  variáveis (`:root`), a mesma tipografia (Inter) e o mesmo padrão de
  componentes (cards, botões, tabelas, badges de status), no estilo do MAPOS:
  sidebar escura fixa, topo claro, cards com ícone colorido, cores de acento
  índigo.
- **Seções "Veículos" e "Motoristas"** agora puxam dados reais das novas
  tabelas `veiculos` e `motoristas`, em vez de números fixos no código
  (`8`, `12`, `45230.50`...).
- Layout **responsivo** (sidebar vira menu deslizante no celular), modo claro/escuro
  mantido e funcional, mensagens de erro/sucesso com toasts.

## Instalação

1. Crie o banco de dados importando `database/targino_tur.sql`
   (ele já cria o schema `targino_tur` e alguns dados de exemplo).
2. Ajuste as credenciais em `config/database.php` se necessário.
3. Suba a pasta para o seu servidor com PHP 8+ e extensão `mysqli`.
4. Acesse `index.php`. Login padrão:
   - **E-mail:** `admin@targinotur.com.br`
   - **Senha:** `admin123`

   (Troque essa senha ou crie um novo usuário pelo cadastro assim que possível.)

## Estrutura

```
index.php              Login / cadastro (público)
login.php               Processa login
register.php             Processa cadastro
logout.php               Encerra sessão
dashboard.php            Painel principal (protegido)
nova_viagem_form.php     Cadastro de viagem (protegido)
novo_cliente_form.php    Cadastro de cliente (protegido)
config/database.php      Conexão MySQLi
includes/auth.php        Sessão / proteção de rotas
includes/functions.php   Consultas usadas nas páginas e na API
api/*.php                Endpoints JSON usados pelo dashboard.php via fetch()
assets/css/style.css        Design system do painel
assets/css/login_styles.css Design system do login
assets/js/main.js           Interações do painel
assets/js/login.js          Interações do login/cadastro
database/targino_tur.sql    Schema + dados de exemplo
```

