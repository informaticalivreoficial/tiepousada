# Histórico do projeto — Pousada do Tié

Registro cronológico do que foi feito no sistema. Serve como memória entre sessões de trabalho: **leia antes de começar** e **adicione uma entrada ao terminar**.

## Como registrar

Acrescente uma entrada **no fim do arquivo**, copiando o modelo:

```md
## AAAA-MM-DD — Título curto da tarefa

**Objetivo:** o que se queria resolver.
**Feito:**
- item 1
- item 2
**Arquivos:** `caminho/arquivo.php`, `resources/views/...`
**Testes:** como validar / o que foi testado.
**Pendências:** o que ficou em aberto (ou "nenhuma").
```

Regras:
- Uma entrada por sessão/tarefa relevante; não reescreva entradas antigas.
- Se uma decisão anterior for revertida, registre na entrada nova o motivo.
- Não inclua senhas, tokens ou dados de clientes.

---

## Estado atual (retrato)

- Laravel 10 + PHP 8.1 (Sail) + MariaDB 10, painel AdminLTE 3, site em Blade (`web/default` e `web/thema-2024`).
- Módulos: apartamentos, reservas, avaliações, posts/blog, galerias, slides, menus, selos, newsletter, whatsapp, configurações, usuários.
- Últimos commits antes deste registro: `affb983 fix email send`, `c70e2cb fix seo`, `24eaa67 update emails mvc`, `b77e1b3 fix whatsapp`.
- Ambiente local sobe com `docker compose up -d` (containers `pousada-do-tie-*`).

---

## 2026-12-01 — Criação do agente especializado e do histórico

**Objetivo:** ter um agente de IA dedicado ao sistema e um histórico para dar continuidade ao trabalho entre sessões.
**Feito:**
- Criado o agente de projeto `.opencode/agents/pousada.md` (modo `all`), com contexto de stack, estrutura, domínio da pousada, comandos Sail e regras de trabalho.
- Criado este histórico em `docs/historico.md`, com formato padronizado de entrada.
- Agente configurado para ler e atualizar este arquivo a cada tarefa.
**Arquivos:** `.opencode/agents/pousada.md`, `docs/historico.md`
**Testes:** conferir que o agente "pousada" aparece na lista de agentes do OpenCode.
**Pendências:** avaliar criar um `AGENTS.md` na raiz para que o agente padrão (build) também leia o histórico.

## 2026-12-01 — Tablet como segunda tela (fora do escopo do sistema)

**Objetivo:** usar o tablet Xiaomi como segunda tela no Xubuntu para o navegador, com o VS Code no notebook.
**Feito:**
- Instalado o **Deskreen** (AppImage em `~/Applications/Deskreen/Deskreen.AppImage`) com atalho em `~/.local/share/applications/deskreen.desktop`.
- Confirmado que adaptador HDMI não resolve: o tablet não tem entrada de vídeo; a solução é compartilhamento de janela via rede.
**Pendências:** nenhuma. Se quiser controle por toque no tablet, avaliar o Weylus.

## 2026-12-01 — Início da migração do admin para Tailwind + Livewire 3 (Apartamentos)

**Objetivo:** iniciar a saída do AdminLTE 3 (jQuery) e refatorar o painel com Tailwind CSS + Livewire 3, usando as cores do tema público. Módulo piloto: Apartamentos.

**Decisão:** trocar a base visual por um layout próprio em Tailwind, migrando módulo a módulo. O AdminLTE 3 depende de jQuery; a remoção total do jQuery só termina quando todos os módulos saírem dele.

**Feito:**
- Instalado `livewire/livewire` ^3.8.12 e `tailwindcss` ^3.4 + `autoprefixer`.
- Paleta extraída do tema `thema-2024`: laranja `#FF6600` (marca), marrom `#B5876D` (secundária), azul-ardósia `#2D3E50` (escura) e azul `#105595` (hover). Configurada em `tailwind.config.js`.
- Criado layout novo `resources/views/admin/layouts/app.blade.php` (Tailwind, sidebar a partir de `config('adminlte.menu')`, flash, sem jQuery; Alpine vem do Livewire). O conteúdo do componente entra via `$slot`.
- Criados parciais `layouts/partials/sidebar.blade.php` e `flash.blade.php`.
- Migrado Apartamentos para Livewire 3:
  - `App\Livewire\Admin\Apartamentos\Index` + view: busca, paginação, toggle de status, modal de exclusão.
  - `App\Livewire\Admin\Apartamentos\Form` + view: abas (dados/estrutura/fotos/SEO), upload múltiplo, capa, remoção de imagens, máscara de moeda em JS puro, slug/validação.
- Rotas `apartamentos.index`, `apartamentos.create` e `apartamentos.edit` agora apontam para os componentes Livewire; rotas auxiliares antigas foram mantidas para compatibilidade (ex.: `apartamentos.SetStatus`, usada por `reservas/pendentes`).
- Removidas as views antigas `admin/apartamentos/{index,create,edit}.blade.php` e os métodos `index/create/edit` do `ApartamentoController` (sem rota).
- Ajustados redirecionamentos do controller para o parâmetro `apartamento`.
- Adicionados scripts `npm run tailwind` e `npm run tailwind:watch` para compilar o CSS do admin.

**Arquivos:** `tailwind.config.js`, `resources/css/admin.css`, `public/css/admin.css`, `webpack.mix.js`, `package.json`, `resources/views/admin/layouts/**`, `resources/views/livewire/admin/apartamentos/**`, `app/Livewire/Admin/Apartamentos/**`, `routes/web.php`, `app/Http/Controllers/Admin/ApartamentoController.php`.

**Testes:**
- `php artisan route:list --path=admin/apartamentos` OK.
- `php artisan view:cache` OK (Blade compila).
- Render via Livewire/tinker: Index (200), Form create (200); layout renderiza; `public/css/admin.css` gerado com as classes da marca.
- Não foi possível testar a tela de edição porque o banco local está sem apartamentos.

**Pendências:**
- Migrar os demais módulos (menus, selos, galerias, posts, reservas, usuários, newsletter, whatsapp, configurações, dashboard) e só então remover `jeroennoten/laravel-adminlte` e o jQuery.
- Definir se o menu deve sair de `config/adminlte.php` para um `config/painel.php` quando o AdminLTE for removido.
- `npm run prod` (Mix) falha no Node 26 por incompatibilidade do `webpack-cli`/`yargs` (ESM). Por ora, usar `npm run tailwind` para compilar o CSS do admin.
- `apartamentos.marcadagua` aponta para o método inexistente `imageWatermark` (problema pré-existente).
- Testar upload real no disco configurado (S3/local) e a edição com um apartamento existente.
- O editor rico (Summernote, jQuery) foi substituído por `<textarea>` no campo `descricao`. Avaliar um editor sem jQuery (TinyMCE/Quill) para manter a experiência de formatação.
- O campo de metatags (jQuery tagsinput) virou texto separado por vírgula; se necessário, recriar as tags com Alpine.

## 2026-12-01 — Build migrado de Laravel Mix para Vite

**Objetivo:** resolver a falha do `npm run dev` no Node 26 (erro de ESM do `yargs` via `webpack-cli`/Laravel Mix) e padronizar o build no Vite, que é o padrão do Laravel 10.

**Decisão:** remover o Laravel Mix e usar Vite 5 + `laravel-vite-plugin` 1.3. O build compila apenas `resources/css/admin.css` (Tailwind), que é o único asset consumido pelo painel novo — `enabled_laravel_mix` já era `false` e o `app.js`/`app.scss` do Mix não eram usados por nenhuma view.

**Feito:**
- Instalados `vite@^5.4.21` e `laravel-vite-plugin@^1.3.0`; removido `laravel-mix`.
- Criado `vite.config.mjs` (extensão `.mjs` porque o `package.json` não é `type: module` e o plugin é ESM-only) com input `resources/css/admin.css`.
- Criado `postcss.config.js` com `tailwindcss` e `autoprefixer`.
- Scripts: `npm run dev` = `vite`, `npm run build` = `vite build`, `npm run preview` = `vite preview`; removidos os scripts do Mix e do Tailwind CLI.
- O layout novo passou a carregar `@vite('resources/css/admin.css')` em vez de `asset('css/admin.css')`.
- Removidos `webpack.mix.js` e `public/css/admin.css` (CSS antigo compilado pelo CLI).
- `/public/build` adicionado ao `.gitignore`.
- `.styleci.yml` atualizado para ignorar `vite.config.mjs`.

**Arquivos:** `package.json`, `package-lock.json`, `vite.config.mjs`, `postcss.config.js`, `resources/views/admin/layouts/app.blade.php`, `.gitignore`, `.styleci.yml`, `webpack.mix.js` (removido), `public/css/admin.css` (removido).

**Testes:**
- `npm run build` OK: gerou `public/build/manifest.json` + `assets/admin-*.css` (28,62 kB).
- `npm run dev` OK: servidor Vite sobe, escreve `public/hot` com a porta correta e serve `resources/css/admin.css` (HTTP 200).
- `/admin/apartamentos` e `/admin/apartamentos/create` => 200, referenciando `/build/assets/...` no build e o Vite client em dev, sem jQuery.
- `/admin` (dashboard AdminLTE) continua 200.
- `php artisan view:cache` OK.

**Pendências:**
- Em deploy, rodar `npm ci && npm run build` (o workflow em `arquivos_locais/.github/workflows/deploy.yml` já usa `npm run build`).
- A branch `enabled_laravel_mix` do `resources/views/vendor/adminlte/master.blade.php` ainda usa `mix()` (código morto, pois a config está `false`); remover quando o AdminLTE sair.
- O Vite dev usa `localhost`/`127.0.0.1`; para acessar o painel de outro dispositivo na rede, configurar `server.host`/`hmr.host`.
- Os scripts `tailwind`/`tailwind:watch` deixaram de existir; o CSS do admin agora é compilado pelo Vite.

## 2026-12-01 — Factory e seeder de Apartamentos

**Objetivo:** popular o banco local do Sail para validar a listagem e a edição do módulo Apartamentos, que estava sem registros (`0` apartamentos).

**Feito:**
- Criada `database/factories/ApartamentoFactory.php` com dados aleatórios em pt-BR, valores monetários no formato brasileiro (os mutators do model esperam `"380,00"`) e o estado `inativo()`.
- Criada `database/seeders/ApartamentoSeeder.php` com 7 acomodações realistas, usando `updateOrCreate` por `slug` (idempotente). Uma delas fica inativa para testar o toggle de status.
- `DatabaseSeeder` passou a chamar `ApartamentoSeeder` após os seeders existentes.
- Seeder executado duas vezes: manteve 7 registros.
- Validado:
  - Admin `/admin/apartamentos` lista os 7 registros.
  - Edição (`/admin/apartamentos/{id}/edit`) monta o formulário com título, dormitórios, status e valor formatado.
  - Site público `/acomodacoes` e `/acomodacao/suite-vista-mar` retornam 200 e a acomodação inativa não aparece.

**Arquivos:** `database/factories/ApartamentoFactory.php`, `database/seeders/ApartamentoSeeder.php`, `database/seeders/DatabaseSeeder.php`.

**Pendências:**
- O seeder não cria imagens; a capa usa o placeholder `backend/assets/images/image.jpg`. Se quiser, criar depois um seeder de `ApartamentoGb` copiando fotos para `apartamentos/{id}`.
- O `phpunit.xml` está sem banco de testes próprio (`DB_DATABASE` comentado). Testes com `RefreshDatabase` usariam o banco `tiepousada` e podem apagar dados; configurar o banco `testing` antes de criar testes de banco.
- Existe um volume antigo `pousada-cavalo-marinho_sail-mariadb` (DB `cavalo`) com tabelas de apartamentos. Não foi tocado; se quiser os dados reais antigos, avaliar importação.

## 2026-12-01 — Migração do módulo Selos para Livewire 3

**Objetivo:** continuar a saída do AdminLTE 3, migrando Selos para Tailwind + Livewire 3 e removendo o jQuery do módulo.

**Feito:**
- `App\Livewire\Admin\Selos\Index`: busca por título, paginação (15), toggle de status e modal de exclusão com remoção da imagem.
- `App\Livewire\Admin\Selos\Form`: cadastro/edição com título, status, link, descrição, upload de imagem (JPG/PNG/WebP até 4 MB), preview e remoção da imagem atual.
- Views `resources/views/livewire/admin/selos/{index,form}.blade.php` usando o layout novo.
- Rotas `selos.index`, `selos.create` e `selos.edit` agora apontam para os componentes Livewire. Rotas antigas (`store`, `update`, `delete`, `deleteon`, `selo.SetStatus`) removidas.
- Removidos `app/Http/Controllers/Admin/SeloController.php`, `app/Http/Requests/Admin/SeloRequest.php` e as views `resources/views/admin/selos/*` (AdminLTE/jQuery).
- Upload mantém o padrão antigo: `env('AWS_PASTA').'selos'` com nome via slug + timestamp.

**Arquivos:** `app/Livewire/Admin/Selos/**`, `resources/views/livewire/admin/selos/**`, `routes/web.php`, `app/Http/Controllers/Admin/SeloController.php` (removido), `app/Http/Requests/Admin/SeloRequest.php` (removido), `resources/views/admin/selos/**` (removidos).

**Testes:**
- `php artisan route:list --path=admin/selos` OK (3 rotas).
- `php artisan view:cache` OK.
- Livewire: criar com upload fake, listar, editar, alternar status e excluir; tudo em transação com rollback.
- HTTP: `/admin/selos`, `/admin/selos/create` e `/admin/selos/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- A descrição usa `<textarea>` (o Summernote/jQuery saiu). Avaliar um editor sem jQuery depois.
- Próximos módulos: Categorias, Avaliações, Menus, Slides, Galerias, Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-01 — Commits da migração acumulada

**Objetivo:** registrar em commits o trabalho de base (Vite, Livewire, Apartamentos, Selos) antes de continuar os módulos.

**Commits criados:**
- `build: migra Laravel Mix para Vite com Tailwind CSS`
- `feat(admin): adiciona Livewire 3 e novo layout em Tailwind`
- `feat(admin): migra módulo de apartamentos para Livewire`
- `test(seed): adiciona factory e seeder de apartamentos`
- `feat(admin): migra módulo de selos para Livewire`

A remoção de `.github/workflows/deploy.yml` ficou fora desses commits por ser alteração pré-existente do usuário.

## 2026-12-01 — Migração do módulo Categorias para Livewire 3

**Objetivo:** migrar o CRUD de categorias de posts (`CatPost`) para Tailwind + Livewire 3, eliminando o jQuery/AJAX do módulo.

**Feito:**
- `App\Livewire\Admin\Categorias\Index`: busca por título (inclusive subcategorias), paginação (15), toggle de status, contagem de posts por categoria e modal de exclusão.
- `App\Livewire\Admin\Categorias\Form`: cadastro/edição de categoria e subcategoria, com tipo herdado da categoria pai e slug gerado por `setSlug()`.
- Views `resources/views/livewire/admin/categorias/{index,form}.blade.php` no layout novo, com destaque para categorias inativas e subcategorias indentadas.
- Rotas `categorias.index`, `categorias.create` e `categorias.edit` agora apontam para os componentes Livewire. Removidas `categorias.store`, `categorias.update`, `categorias.delete` e `categorias.deleteon`.
- Exclusão: bloqueia categoria que possui subcategorias; quando possui posts, o modal avisa que os posts serão removidos (a FK `posts.categoria` usa `ON DELETE CASCADE`).
- Removidos `app/Http/Controllers/Admin/CatPostController.php`, `app/Http/Requests/Admin/CatPost.php` e as views `resources/views/admin/categorias/*`.

**Arquivos:** `app/Livewire/Admin/Categorias/**`, `resources/views/livewire/admin/categorias/**`, `routes/web.php`, `app/Http/Controllers/Admin/CatPostController.php` (removido), `app/Http/Requests/Admin/CatPost.php` (removido), `resources/views/admin/categorias/**` (removidos).

**Testes:**
- `php artisan route:list --path=categorias` OK (3 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar categoria, criar subcategoria herdando tipo, editar (slug atualizado), toggle de status, bloqueio de exclusão com subcategoria, exclusão de subcategoria e exclusão de categoria com post em cascata.
- HTTP: `/admin/posts/categorias`, `/admin/posts/categorias/create`, `/admin/posts/categorias/create/{id}` e `/admin/categorias/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- Próximos módulos: Avaliações, Menus, Slides, Galerias, Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-01 — Migração do módulo Avaliações para Livewire 3

**Objetivo:** migrar a gestão de avaliações de clientes (`Avaliacoes`) para Tailwind + Livewire 3.

**Feito:**
- `App\Livewire\Admin\Avaliacoes\Index`: busca por nome, e-mail, cidade e UF; paginação (15); toggle de status; modal de exclusão; e botão de envio de e-mail reaproveitando o fluxo existente (`route('email.send')`) com um formulário POST comum.
- `App\Livewire\Admin\Avaliacoes\Form`: cadastro/edição de nome, e-mail, status, região, UF, cidade e comentário (`questao_7_content`). As notas das questões e o check-out continuam vindo do formulário público.
- Views `resources/views/livewire/admin/avaliacoes/{index,form}.blade.php` no layout novo.
- Rotas `avaliacoes.index`, `avaliacoes.create` e `avaliacoes.edit` agora apontam para os componentes Livewire. Removidas `avaliacoes.store`, `avaliacoes.update`, `avaliacoes.delete`, `avaliacoes.deleteon`, `avaliacoes.avaliacoesSetStatus` e `avaliacoes.fetchCity`.
- Removidos `app/Http/Controllers/Admin/AvaliacaoController.php`, `app/Http/Requests/Admin/AvaliacaoRequest.php` e as views `resources/views/admin/avaliacoes/*`.

**Arquivos:** `app/Livewire/Admin/Avaliacoes/**`, `resources/views/livewire/admin/avaliacoes/**`, `routes/web.php`, `app/Http/Controllers/Admin/AvaliacaoController.php` (removido), `app/Http/Requests/Admin/AvaliacaoRequest.php` (removido), `resources/views/admin/avaliacoes/**` (removidos).

**Testes:**
- `php artisan route:list --path=avaliacoes` OK (3 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar, listar, editar, toggle de status, excluir e validar nome/e-mail.
- HTTP: `/admin/avaliacoes`, `/admin/avaliacoes/create` e `/admin/avaliacoes/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- O envio de e-mail continua usando o formulário antigo (`admin.email.send`), que ainda é AdminLTE/jQuery.
- Próximos módulos: Menus, Slides, Galerias, Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-01 — Migração do módulo Menus para Livewire 3

**Objetivo:** migrar a gestão de links do menu (`Menu`) para Tailwind + Livewire 3.

**Feito:**
- `App\Livewire\Admin\Menus\Index`: busca por título (inclusive sub links), paginação (15), toggle de status, modal de exclusão e link direto para o destino (página publicada ou URL externa).
- `App\Livewire\Admin\Menus\Form`: cadastro/edição de links e sub links, com tipo Página/URL, seleção de página publicada, URL externa, status e destino (nova/mesma janela). Ao trocar o tipo, o campo oposto é limpo. O tipo passa a ser editável também em links raiz.
- Views `resources/views/livewire/admin/menus/{index,form}.blade.php` no layout novo, com sub links indentados.
- Rotas `menus.index`, `menus.create` e `menus.edit` agora apontam para os componentes Livewire. Removidas `menus.store`, `menus.update`, `menus.delete`, `menus.deleteon` e `menus.menuSetStatus`.
- Exclusão bloqueia links que possuem sub links; sub links podem ser excluídos pelo modal.
- Removidos `app/Http/Controllers/Admin/MenuController.php`, `app/Http/Requests/Admin/MenuRequest.php` e as views `resources/views/admin/menus/*`.

**Arquivos:** `app/Livewire/Admin/Menus/**`, `resources/views/livewire/admin/menus/**`, `routes/web.php`, `app/Http/Controllers/Admin/MenuController.php` (removido), `app/Http/Requests/Admin/MenuRequest.php` (removido), `resources/views/admin/menus/**` (removidos).

**Testes:**
- `php artisan route:list --path=menus` OK (3 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar link de página, link de URL, sub link, editar, listar, toggle de status, bloqueio de exclusão com sub links, exclusão de sub link e dos links raiz; validação de título e URL.
- HTTP: `/admin/menus`, `/admin/menus/create`, `/admin/menus/create/{id}` e `/admin/menus/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- Próximos módulos: Slides, Galerias, Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-01 — Migração do módulo Slides para Livewire 3

**Objetivo:** migrar o gerenciamento de banners/slides para Tailwind + Livewire 3, mantendo upload de imagem e expiração.

**Feito:**
- `App\Livewire\Admin\Slides\Index`: busca por título, paginação (15), preview ampliado da imagem, indicação de expiração (vermelho/verde), link externo, toggle de status e modal de exclusão com remoção da imagem.
- `App\Livewire\Admin\Slides\Form`: cadastro/edição de título, status, expiração (`dd/mm/aaaa`), categoria, URL, destino, descrição e upload de imagem (JPG/PNG/WebP até 8 MB), com preview e remoção da imagem atual. Slug gerado por `setSlug()`.
- Views `resources/views/livewire/admin/slides/{index,form}.blade.php` no layout novo.
- Rotas `slides.index`, `slides.create` e `slides.edit` agora apontam para os componentes Livewire. Removidas `slides.store`, `slides.update`, `slides.delete`, `slides.deleteon` e `slides.slideSetStatus`.
- Removidos `app/Http/Controllers/Admin/SlideController.php`, `app/Http/Requests/Admin/Slide.php` e as views `resources/views/admin/slides/*`.
- Upload mantém o padrão antigo (`env('AWS_PASTA').'slides'`, slug + timestamp) e aceita data opcional de expiração.

**Arquivos:** `app/Livewire/Admin/Slides/**`, `resources/views/livewire/admin/slides/**`, `routes/web.php`, `app/Http/Controllers/Admin/SlideController.php` (removido), `app/Http/Requests/Admin/Slide.php` (removido), `resources/views/admin/slides/**` (removidos).

**Testes:**
- `php artisan route:list --path=slides` OK (3 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar com upload fake e data de expiração, listar, editar com nova imagem, remover imagem, toggle de status, excluir e validar título/data.
- HTTP: `/admin/slides`, `/admin/slides/create` e `/admin/slides/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- A descrição do slide usa `<textarea>`; o editor rico (Summernote) saiu com o jQuery. Reavaliar um editor sem jQuery junto com Posts.
- Próximos módulos: Galerias, Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-01 — Migração do módulo Galerias para Livewire 3

**Objetivo:** migrar o gerenciamento de galerias e suas imagens (`Galeria` + `GaleriaGb`) para Tailwind + Livewire 3, sem o AJAX/jQuery antigo.

**Feito:**
- `App\Livewire\Admin\Galerias\Index`: busca por título, paginação (15), capa com preview ampliado, views, contagem de imagens, toggle de status e modal de exclusão avisando quantas imagens serão removidas.
- `App\Livewire\Admin\Galerias\Form`: cadastro/edição de título, status e conteúdo; upload múltiplo de imagens (JPG/PNG/WebP até 8 MB cada); grade das imagens existentes com "definir como capa" e remoção individual. A primeira imagem de uma galeria sem capa é marcada automaticamente como capa.
- Views `resources/views/livewire/admin/galerias/{index,form}.blade.php` no layout novo; preview protegido para arquivos não-imagem (`isPreviewable()`), evitando exceção em upload inválido.
- Rotas `galerias.index`, `galerias.create` e `galerias.edit` agora apontam para os componentes Livewire. Removidas `galerias.store`, `galerias.update`, `galerias.delete`, `galerias.deleteon`, `galerias.imageRemove`, `galerias.imageSetCover` e `galerias.galeriaSetStatus`. A rota pública `web.galerias` permanece.
- Exclusão remove os arquivos de cada imagem e o diretório `env('AWS_PASTA').'galerias/{id}'`.
- Removidos `app/Http/Controllers/Admin/GaleriaController.php`, `app/Http/Requests/Admin/GaleriaRequest.php` e as views `resources/views/admin/galerias/*`.

**Arquivos:** `app/Livewire/Admin/Galerias/**`, `resources/views/livewire/admin/galerias/**`, `routes/web.php`, `app/Http/Controllers/Admin/GaleriaController.php` (removido), `app/Http/Requests/Admin/GaleriaRequest.php` (removido), `resources/views/admin/galerias/**` (removidos).

**Testes:**
- `php artisan route:list --path=galerias` OK (3 rotas de admin + a pública).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar com 2 uploads fake, listar, editar, adicionar imagem, definir capa, remover imagem (arquivo apagado), toggle de status, excluir galeria (imagens em cascata) e validar arquivo inválido.
- HTTP: `/admin/galerias`, `/admin/galerias/create` e `/admin/galerias/{id}/edit` => 200, com Vite e sem jQuery.
- `php artisan test` OK (2 testes).

**Pendências:**
- O conteúdo da galeria usa `<textarea>`; editor rico fica para a etapa de Posts.
- Próximos módulos: Posts, Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-02 — Migração do módulo Posts para Livewire 3

**Objetivo:** migrar artigos, notícias e páginas (`Post` + `PostGb`) para Tailwind + Livewire 3, eliminando o jQuery/AJAX do módulo e mantendo as rotas públicas do blog intactas.

**Feito:**
- `App\Livewire\Admin\Posts\Index`: listagem por seção (`artigos`, `noticias`, `paginas`), busca por título, paginação (15), capa com preview ampliado, categoria, views, contagem de imagens, toggle de status e botão de destaque (único no site).
- `App\Livewire\Admin\Posts\Form`: cadastro/edição de título, autor (usuários admin/editor), tipo (artigo/notícia/página), categoria em `<optgroup>` (subcategorias da raiz do tipo, como no AJAX antigo), status, comentários, agendamento de publicação (`dd/mm/aaaa`), metatags e conteúdo.
- Upload múltiplo de imagens (JPG/PNG/WebP até 8 MB), preview protegido com `isPreviewable()`, grade das imagens existentes com "definir como capa" e remoção individual. A primeira imagem de um post sem capa vira capa automaticamente.
- O tipo passou a ser editável também em artigos e páginas; ao trocar o tipo, a categoria é limpa e recarregada. Incluído o tipo "Notícia", que já existia nas rotas públicas e no model.
- Layout em abas (Conteúdo/Imagens) feito com Alpine, sem jQuery.
- Rotas `posts.artigos`, `posts.noticias`, `posts.paginas`, `posts.create` e `posts.edit` preservadas. Removidas `posts.store`, `posts.update`, `posts.delete`, `posts.deleteon`, `posts.destaque`, `posts.postSetStatus`, `posts.postSetMenu`, `posts.imageRemove`, `posts.imageSetCover` e `posts.categoriaList`.
- Exclusão remove todas as imagens e o diretório `env('AWS_PASTA').{secao}/{id}` (corrigindo o bug antigo que apagava só a primeira imagem e sem o prefixo `AWS_PASTA`). Posts vinculados a itens de menu (`menus.post`, FK sem cascade) têm a exclusão bloqueada com aviso amigável.
- Adicionada a entrada "Notícias" no submenu de Posts do `config/adminlte.php`.
- Removidos `app/Http/Controllers/Admin/PostController.php`, `app/Http/Requests/Admin/Post.php` e as views `resources/views/admin/posts/*`.

**Arquivos:** `app/Livewire/Admin/Posts/**`, `resources/views/livewire/admin/posts/**`, `routes/web.php`, `config/adminlte.php`, `app/Http/Controllers/Admin/PostController.php` (removido), `app/Http/Requests/Admin/Post.php` (removido), `resources/views/admin/posts/**` (removidos).

**Testes:**
- `php artisan route:list --path=posts` OK (artigos, noticias, paginas, create, edit + categorias).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar artigo com 2 uploads fake (slug, `publish_at` convertido, capa automática), listar, editar (slug e data nulos), definir capa, remover imagem (arquivo apagado), toggle de status, destaque, bloqueio de exclusão por menu e exclusão do post com imagens; validações de campos e de data.
- HTTP: `/admin/posts/artigos`, `/admin/posts/noticias`, `/admin/posts/paginas`, `/admin/posts/create` e `/admin/posts/{id}/edit` => 200, com Vite e sem jQuery.
- `npm run build` OK (novas classes Tailwind compiladas).
- `php artisan test` OK (2 testes).

**Pendências:**
- O conteúdo ainda usa `<textarea>` (texto/HTML), sem editor rico. Decisão registrada: manter sem jQuery por enquanto; reavaliar um editor baseado em JS moderno (ex.: Quill/TipTap) numa etapa própria.
- Ao trocar o tipo de um post com imagens, os arquivos antigos podem ficar no diretório da seção anterior (a exclusão remove pelos caminhos individuais, mas não a pasta antiga). Avaliar limpeza na troca de tipo.
- Próximos módulos: Reservas, Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-02 — Migração do módulo Reservas para Livewire 3

**Objetivo:** migrar as reservas para Tailwind + Livewire 3, corrigindo o módulo que estava incompleto (view `create`/`finalizadas` vazias, controller sem `update/delete/deleteon` e toggle de status apontando para a rota de apartamentos).

**Feito:**
- `App\Livewire\Admin\Reservas\Index`: listagem por situação via rotas `reservas.pendentes` (status 1) e `reservas.finalizadas` (status 0), busca por código/nome/e-mail, paginação (15), toggle de status e modal de exclusão.
- `App\Livewire\Admin\Reservas\Form`: cadastro e edição de cliente, apartamento, status, check-in/check-out (`dd/mm/aaaa`), adultos (1–5), crianças 0–5, valor da venda (máscara de moeda) e notas adicionais. Código gerado no mesmo formato do formulário público (`00` + aleatório), garantindo unicidade.
- Create implementado (antes a view era vazia e não havia `store`), permitindo cadastrar reservas manualmente e finalizar as vindas do site (atribuindo apartamento e mudando o status).
- Rotas `reservas.pendentes`, `reservas.finalizadas`, `reservas.create` e `reservas.edit` preservadas/apontando para Livewire. Removidas `reservas.update`, `reservas.delete` e `reservas.deleteon`.
- Removidos `app/Http/Controllers/Admin/ReservaController.php` e as views `resources/views/admin/reservas/*`.
- Corrigido `Reservas::setValorVendaAttribute`, que chamava um método `convertStringToDouble` inexistente (qualquer valor de venda quebrava o save).

**Arquivos:** `app/Livewire/Admin/Reservas/**`, `resources/views/livewire/admin/reservas/**`, `app/Models/Reservas.php`, `routes/web.php`, `app/Http/Controllers/Admin/ReservaController.php` (removido), `resources/views/admin/reservas/**` (removidos).

**Testes:**
- `php artisan route:list --path=reservas` OK (4 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar reserva (código gerado, valor `R$ 1.234,56` → 1234.56, datas convertidas), editar (finalizar, limpar apartamento/valor), listar pendentes/finalizadas, toggle de status, excluir; validações de cliente, data inválida e check-out anterior ao check-in.
- HTTP: `/admin/reservas-pendentes`, `/admin/reservas-finalizadas`, `/admin/reservas/create` e `/admin/reservas/{id}/edit` => 200, com Vite e sem jQuery.
- `npm run build` OK; `php artisan test` OK (2 testes).

**Pendências:**
- O select de cliente carrega todos os clientes (`client = 1`, ~435) de uma vez; a página de formulário fica grande (~116 KB). Se a base crescer, trocar por um seletor com busca.
- Reservas antigas sem apartamento continuam aparecendo como "Não definido" até serem editadas.
- Próximos módulos: Usuários, Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-02 — Correção da conversão de valores monetários

**Objetivo:** corrigir a gravação de valores monetários que chegavam mascarados (ex.: `R$ 1.234,56`) nos formulários migrados.

**Feito:**
- `Apartamento::convertStringToDouble` passou a remover símbolos (`R$`, espaços) antes de normalizar separadores; antes `floatval("R$ 1234.56")` resultava em `0`.
- `Reservas` recebeu `convertStringToDouble` com a mesma normalização (detalhado na entrada de Reservas).

**Arquivos:** `app/Models/Apartamento.php`, `app/Models/Reservas.php`.

**Testes:** verificado via tinker que `R$ 1.234,56`, `1234,56` e `1500` resultam em `1234.56`, `1234,56` e `1500`, respectivamente.

## 2026-12-02 — Migração do módulo Usuários para Livewire 3

**Objetivo:** migrar clientes, time, perfil e cadastro/edição de usuários para Tailwind + Livewire 3, eliminando o jQuery/AJAX do módulo.

**Feito:**
- `App\Livewire\Admin\Usuarios\Index`: lista **Clientes** (`client = 1`) e **Time** (`admin` ou `editor`) via rotas com `secao`, busca por nome/e-mail, paginação (15 clientes / 12 time), toggle de status, avatar com fallback por gênero, link de WhatsApp, envio de e-mail (reaproveitando `route('email.send')`), atalhos para perfil/edição e exclusão.
- `App\Livewire\Admin\Usuarios\Show`: perfil completo (dados pessoais, contato, endereço e redes sociais), com link para edição quando permitido.
- `App\Livewire\Admin\Usuarios\Form`: cadastro/edição com dados pessoais, endereço, contato, redes sociais, permissões (Editor/Administrativo/Cliente/Super Administrador), avatar e senha. Abas feitas com Alpine, sem jQuery.
- Máscaras de CPF/telefone/CEP em JS puro e busca de endereço via ViaCEP **no servidor** (`Http::get`), substituindo o AJAX jQuery.
- Regras de segurança preservadas/ajustadas: não é possível excluir a própria conta nem um Super Administrador; Super Administradores só podem ser editados por outro Super Administrador (HTTP 403); um ator que não é Super Administrador não consegue conceder/remover `superadmin` nem redefinir a senha de outro usuário.
- Ao editar, a senha só é exibida para Super Administrador (campo vazio = mantém a atual). Antes o formulário expunha a senha em texto puro no campo; isso não foi replicado.
- Se nenhum perfil for marcado, o usuário é salvo como Cliente. Novos usuários são criados com `status = 1` (antes o padrão do banco deixava o usuário inativo).
- Rotas `users.index`, `users.team`, `users.view`, `users.create` e `users.edit` preservadas (com `{id}`). Removidas `users.search`, `users.store`, `users.update`, `users.delete`, `users.deleteon`, `users.userSetStatus` e `users.fetchCity`.
- Removidos `app/Http/Controllers/Admin/UserController.php`, `app/Http/Requests/Admin/User.php` e as views `resources/views/admin/users/*` (incluindo `show.blade.php`, que era um resquício do layout antigo `admin.master`).

**Arquivos:** `app/Livewire/Admin/Usuarios/**`, `resources/views/livewire/admin/usuarios/**`, `routes/web.php`, `app/Http/Controllers/Admin/UserController.php` (removido), `app/Http/Requests/Admin/User.php` (removido), `resources/views/admin/users/**` (removidos).

**Testes:**
- `php artisan route:list --path=usuarios` OK (5 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar usuário com CPF/e-mail/celular/senha/avatar (CPF e telefones normalizados, senha com hash, `client = 1`, `status = 1`), editar, testar preservação de `superadmin` por ator não-superadmin, bloqueio de autoexclusão e de exclusão de superadmin, toggle de status, exclusão com remoção de avatar, validações e e-mail duplicado.
- HTTP: `/admin/usuarios`, `/admin/usuarios/time`, `/admin/usuarios/view/{id}`, `/admin/usuarios/create`, `/admin/usuarios/{id}/edit` => 200, com Vite e sem jQuery; `/admin/usuarios/{id}/edit` de um Super Administrador por ator não-superadmin => 403.
- `npm run build` OK; `php artisan test` OK (2 testes).

**Pendências:**
- Clientes criados pelo site não têm CPF, data de nascimento, gênero, estado civil nem celular; como a validação antiga já exigia esses campos, a edição desses clientes continua exigindo o preenchimento. Avaliar relaxar essas regras para clientes legados.
- A listagem de clientes tem 435 registros e a página padrão (15 linhas) já fica com ~112 KB por causa da quantidade de botões por linha; se necessário, simplificar as ações.
- Próximos módulos: Newsletter, WhatsApp, Configurações e Dashboard.

## 2026-12-02 — Migração do módulo Newsletter para Livewire 3

**Objetivo:** migrar as listas de e-mail e os inscritos (`NewsletterCat` + `Newsletter`) para Tailwind + Livewire 3, eliminando jQuery/AJAX.

**Feito:**
- `App\Livewire\Admin\Newsletter\Listas\Index`: busca por título, paginação (15), contagem de inscritos, toggle de status, botão "lista padrão" (única no sistema, campo `sistema`) e exclusão com aviso da quantidade de e-mails.
- `App\Livewire\Admin\Newsletter\Listas\Form`: cadastro/edição de título, status, servidor/usuário/porta SMTP, senha SMTP e descrição. Em edição, a senha atual não é exibida e só é alterada quando o campo é preenchido.
- `App\Livewire\Admin\Newsletter\Emails\Index`: inscritos da lista com busca por nome/e-mail, paginação (25), status, autorização, envio de e-mail (reaproveitando `route('email.send')`) e exclusão.
- `App\Livewire\Admin\Newsletter\Emails\Form`: cadastro/edição de nome, e-mail (único), autorização, lista e WhatsApp (máscara em JS puro). O link "Cadastrar E-mail" já abre com a lista selecionada (`?categoria=`).
- Corrigido o toggle de status dos inscritos, que no código antigo chamava a rota de status das listas (`listas.listaSetStatus`); agora alterna `status` e `autorizacao` do inscrito, como fazia o método `emailSetStatus`.
- Exclusão de lista remove os inscritos em cascata (FK `newsletter.categoria`).
- Rotas `listas`, `listas.create`, `listas.edit`, `lista.newsletters`, `lista.newsletter.create` e `listas.newsletter.edit` preservadas. Removidas `listas.padrao`, `listas.listaSetStatus`, `listas.delete`, `listas.deleteon`, `listas.update`, `listas.store`, `listas.newsletter.update`, `listas.newsletter.delete`, `listas.newsletter.deleteon` e `listas.newsletter.store`.
- Removidos `app/Http/Controllers/Admin/NewsletterController.php`, `app/Http/Requests/Admin/NewsletterRequest.php`, `app/Http/Requests/Admin/NewsletterCatRequest.php` e as views `resources/views/admin/newsletters/*`.
- Os botões "Exportar csv/excel" antigos estavam sem ação (`href=""`) e não foram replicados.

**Arquivos:** `app/Livewire/Admin/Newsletter/**`, `resources/views/livewire/admin/newsletter/**`, `routes/web.php`, `app/Http/Controllers/Admin/NewsletterController.php` (removido), `app/Http/Requests/Admin/NewsletterRequest.php` e `NewsletterCatRequest.php` (removidos), `resources/views/admin/newsletters/**` (removidos).

**Testes:**
- `php artisan route:list --path=listas` OK (6 rotas do módulo; as de WhatsApp continuam).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar lista com SMTP, editar preservando a senha e depois trocando, marcar como padrão (única), toggle de status, criar/editar inscrito, listar por lista, toggle de status (status + autorização), excluir inscrito e excluir lista com inscritos em cascata; validações de título, e-mail inválido/duplicado e lista obrigatória.
- HTTP: `/admin/listas`, `/admin/listas/cadastrar`, `/admin/listas/{id}/editar`, `/admin/listas/emails/categoria/{id}`, `/admin/listas/email/cadastrar` e `/admin/listas/email/{id}/edit` => 200, com Vite e sem jQuery.
- `npm run build` OK; `php artisan test` OK (2 testes).

**Pendências:**
- Exportação CSV/Excel das listas não existe (os botões antigos eram vazios). Implementar rotas de exportação se for necessário.
- A página de inscritos (25 linhas) fica em ~126 KB por causa da quantidade de ações por linha; se necessário, simplificar.
- Próximos módulos: WhatsApp, Configurações e Dashboard.

## 2026-12-02 — Migração do módulo WhatsApp para Livewire 3

**Objetivo:** migrar as listas de WhatsApp e seus números (`WhatsappCat` + `Whatsapp`) para Tailwind + Livewire 3, eliminando jQuery/AJAX.

**Feito:**
- `App\Livewire\Admin\Whatsapp\Listas\Index`: busca por título, paginação (15), contagem de números, toggle de status, botão "lista padrão" (única no sistema, campo `sistema`) e exclusão com aviso da quantidade de números.
- `App\Livewire\Admin\Whatsapp\Listas\Form`: cadastro/edição de título, status e descrição.
- `App\Livewire\Admin\Whatsapp\Numeros\Index`: números da lista com busca por nome/número, paginação (25), status, autorização, link direto para conversa no WhatsApp (`WhatsApp::getNumZap`) e exclusão.
- `App\Livewire\Admin\Whatsapp\Numeros\Form`: cadastro/edição de nome, número (máscara em JS puro), autorização e lista. O link "Cadastrar Número" já abre com a lista selecionada (`?categoria=`).
- Toggle de status do número alterna `status` e `autorizacao`, como no método antigo `numeroSetStatus`.
- Exclusão de lista remove os números em cascata (FK `whatsapps.categoria`).
- Rotas `listas.whatsapp`, `lista.whatsapp.create`, `lista.whatsapp.edit`, `lista.numeros`, `lista.numero.create` e `lista.numero.edit` preservadas. Removidas `lista.whatsapp.padrao`, `lista.whatsapp.SetStatus`, `lista.whatsapp.delete`, `lista.whatsapp.deleteon`, `lista.whatsapp.update`, `lista.whatsapp.store`, `lista.numero.update`, `lista.numero.SetStatus`, `lista.numero.delete`, `lista.numero.deleteon` e `lista.numero.store`.
- Removidos `app/Http/Controllers/Admin/WhatsappController.php`, `app/Http/Requests/Admin/WhatsappRequest.php`, `app/Http/Requests/Admin/WhatsappCatRequest.php` e as views `resources/views/admin/whatsapp/*`.
- Os botões "Exportar csv/excel" antigos estavam sem ação (`href=""`) e não foram replicados.

**Arquivos:** `app/Livewire/Admin/Whatsapp/**`, `resources/views/livewire/admin/whatsapp/**`, `routes/web.php`, `app/Http/Controllers/Admin/WhatsappController.php` (removido), `app/Http/Requests/Admin/WhatsappRequest.php` e `WhatsappCatRequest.php` (removidos), `resources/views/admin/whatsapp/**` (removidos).

**Testes:**
- `php artisan route:list --path=whatsapp` OK (6 rotas).
- `php artisan view:cache` OK.
- Livewire em transação com rollback: criar/editar listas, marcar padrão (garantindo unicidade), toggle de status, criar/editar número, listar por lista, toggle de status (status + autorização), excluir número e excluir lista com números em cascata; validações de título, número obrigatório e lista obrigatória.
- HTTP: `/admin/whatsapp/listas`, `/admin/whatsapp/listas/cadastrar`, `/admin/whatsapp/listas/{id}/editar`, `/admin/whatsapp/numeros/categoria/{id}`, `/admin/whatsapp/numero/cadastrar` e `/admin/whatsapp/numero/{id}/edit` => 200, com Vite e sem jQuery.
- `npm run build` OK; `php artisan test` OK (2 testes).

**Pendências:**
- Exportação CSV/Excel das listas não existe (os botões antigos eram vazios).
- O banco local não tinha listas/números de WhatsApp; os testes criaram registros em transação e fizeram rollback.
- Próximos módulos: Configurações e Dashboard.

## 2026-12-02 — Migração dos módulos Configurações e Dashboard para Livewire 3

**Objetivo:** concluir a migração dos módulos administrativos para Tailwind + Livewire 3, eliminando o AdminLTE/jQuery de Configurações e do Painel de Controle.

**Feito:**
- `App\Livewire\Admin\Configuracoes\Form`: formulário único com abas (Informações Gerais, Redes Sociais, Contato, Mapas, Imagens, SEO e Tema), sem jQuery.
  - Campos de endereço com busca de CEP no servidor via ViaCEP (`updatedCep`), como no módulo de Usuários.
  - Upload/preview dos seis arquivos (meta imagem, logomarca do site, logomarca do gerenciador, favicon, marca d'água e topo), mantendo o padrão de nomes em `env('AWS_PASTA').'configuracoes'` e apagando o arquivo antigo ao substituir.
  - URL do site editável apenas por Super Administrador (validação também no servidor).
  - QrCode gerado com `LaravelQRCode` via output buffering e exibido em modal Alpine.
  - Botão de sitemap reaproveita `SitemapController::gerarxml()` e atualiza os dias exibidos; erros de storage são tratados.
  - Metatags continuam como texto separado por vírgula (o tagsinput jQuery saiu). Os campos `soundclound`/`snapchat` do formulário antigo não foram replicados porque não existem colunas no banco nem estão no `$fillable` do model.
- `App\Livewire\Admin\Dashboard`: painel com indicadores de reservas, apartamentos, clientes e newsletter; totais de publicações; listas dos mais visitados (apartamentos, artigos e páginas).
  - Gráficos feitos em CSS puro (`conic-gradient` para roscas e barras com altura percentual), sem Chart.js/jQuery.
  - Dados do Google Analytics isolados em `try/catch`: se as credenciais/rede falharem, o painel mostra um aviso e continua renderizando.
  - Corrigido o link de edição dos apartamentos, que no painel antigo apontava para `posts.edit`.
- Rotas: `configuracoes.editar` e `home` agora apontam para os componentes Livewire. Removidas `configuracoes.update` e `configuracoes.fetchCity` (esta apontava para um método inexistente).
- Removidos `app/Http/Controllers/Admin/AdminController.php`, `app/Http/Controllers/Admin/ConfigController.php`, `app/Http/Requests/Admin/Configuracoes.php`, `resources/views/admin/dashboard.blade.php` e `resources/views/admin/configuracoes.blade.php`.

**Arquivos:** `app/Livewire/Admin/Configuracoes/Form.php`, `app/Livewire/Admin/Dashboard.php`, `resources/views/livewire/admin/configuracoes/form.blade.php`, `resources/views/livewire/admin/dashboard.blade.php`, `routes/web.php`, `app/Http/Controllers/Admin/AdminController.php` (removido), `app/Http/Controllers/Admin/ConfigController.php` (removido), `app/Http/Requests/Admin/Configuracoes.php` (removido), `resources/views/admin/dashboard.blade.php` (removido), `resources/views/admin/configuracoes.blade.php` (removido).

**Testes:**
- `php artisan route:list --path=admin` OK (`admin` → Dashboard, `admin/configuracoes` → Form).
- `php artisan view:cache` OK.
- `npm run build` OK.
- Livewire em transação com rollback: render dos dois componentes, salvar configurações (nome/CEP/metatags), preservar a URL do site para ator não-superadmin, permitir a troca para Super Administrador, upload de logomarca com `Storage::fake()` e geração de sitemap com discos fake (`diasSitemap` = 0 e arquivo criado).
- HTTP autenticado: `/admin` e `/admin/configuracoes` => 200 (teste temporário executado e removido em seguida).

**Pendências:**
- O envio de e-mail (`admin/email/send` e `admin/email/success`, `EmailController`) continua em AdminLTE/jQuery; é o último fluxo do painel nessa base.
- Só depois de migrar o e-mail é possível remover `jeroennoten/laravel-adminlte` e o jQuery.
- O editor rico (Summernote) saiu de Configurações; a política de privacidade usa `<textarea>` (aceita HTML). Reavaliar um editor sem jQuery numa etapa própria.
- O botão de sitemap depende do disco `s3` configurado em produção; localmente foi validado com `Storage::fake('s3')`.
- `TemplateController` e as views de templates continuam sem rotas no `web.php`; avaliar remoção ou migração quando o AdminLTE sair.

## 2026-12-02 — Migração do envio de e-mail para Livewire 3

**Objetivo:** migrar o último fluxo do painel que ainda dependia de AdminLTE/jQuery (envio de e-mail) para Tailwind + Livewire 3.

**Feito:**
- `App\Livewire\Admin\Email\Enviar`: formulário de composição com remetente, destinatário, cópia opcional, assunto, mensagem e múltiplos anexos.
  - `mount()` lê `nome` e `email` da query string, então os botões de e-mail das listagens continuam abrindo o formulário já preenchido.
  - Remetentes vêm do usuário logado e das configurações globais (sem duplicatas).
  - Mensagem inicial monta a assinatura do usuário/pousada (nome, WhatsApp, telefones, site e redes sociais) com HTML escapado.
  - Anexos usam `WithFileUploads`, com limite de 5 MB por arquivo, prévia da lista e remoção individual.
  - Envio via `Mail::send(new AdminSend($data))` dentro de `try/catch`; falha de SMTP vira mensagem amigável em vez de erro 500.
- `App\Livewire\Admin\Email\Sucesso`: tela de confirmação com atalhos para novo e-mail e painel.
- Formulários de origem (avaliações, newsletter, clientes e time) deixaram de fazer `POST` para `email.send` e passaram a ser links `GET` com `nome`/`email` na query string.
- Rotas: `email.send` e `email.success` agora apontam para os componentes; removidas `email.sendEmail` e `email.suporte`.
- Removido o modal de suporte do AdminLTE (`master.blade.php` e link da navbar), que só era acionado pela navbar antiga e ficou sem uso após a migração do painel.
- Removidos `app/Http/Controllers/Admin/EmailController.php`, `app/Mail/Admin/SuporteSend.php`, `resources/views/admin/email/send.blade.php`, `resources/views/admin/email/success.blade.php` e `resources/views/admin/email/sendsuporte.blade.php`.

**Arquivos:** `app/Livewire/Admin/Email/Enviar.php`, `app/Livewire/Admin/Email/Sucesso.php`, `resources/views/livewire/admin/email/enviar.blade.php`, `resources/views/livewire/admin/email/sucesso.blade.php`, `routes/web.php`, `resources/views/livewire/admin/avaliacoes/index.blade.php`, `resources/views/livewire/admin/newsletter/emails/index.blade.php`, `resources/views/livewire/admin/usuarios/index.blade.php`, `resources/views/livewire/admin/usuarios/time.blade.php`, `resources/views/vendor/adminlte/master.blade.php`, `resources/views/vendor/adminlte/partials/navbar/navbar.blade.php`, `app/Http/Controllers/Admin/EmailController.php` (removido), `app/Mail/Admin/SuporteSend.php` (removido), views antigas de e-mail (removidas).

**Testes:**
- `php artisan route:list --path=admin` OK (`email.send` e `email.success` nos componentes; `email.sendEmail`/`email.suporte` ausentes).
- `php artisan view:cache` OK.
- `npm run build` OK.
- Livewire em transação com rollback: render do formulário com `nome`/`email` da query, envio com `Mail::fake()` e `assertSent(AdminSend)`, validação de destinatário/assunto e render da tela de sucesso.
- HTTP autenticado: `/admin/email/enviar-email` (com e sem query), `/admin/email/success`, `/admin/avaliacoes`, `/admin/listas`, `/admin/usuarios`, `/admin/usuarios/time` => 200; `/login` (guest) => 200 após remover o modal de suporte. Teste temporário executado e removido em seguida.

**Pendências:**
- As telas de autenticação (`resources/views/auth/*`) ainda estendem `adminlte::auth.*`, portanto `jeroennoten/laravel-adminlte` e o jQuery continuam necessários. Migrar o login/recuperação de senha é o próximo passo para remover o pacote.
- `resources/views/admin/email/sendrecoverpass.blade.php` segue sem referências; avaliar remoção.
- O editor rico do e-mail continua como `<textarea>` (aceita HTML), como em Configurações; reavaliar um editor sem jQuery numa etapa própria.
- `config/adminlte.php` ainda é usado pelo sidebar/menu do painel novo e pelas telas de auth; revisar quando o AdminLTE sair.

## 2026-12-02 — Autenticação em Tailwind + Livewire com 2FA por e-mail

**Objetivo:** migrar todas as telas de autenticação para Tailwind + Livewire 3, eliminando o AdminLTE/jQuery do fluxo de login, e adicionar verificação em duas etapas com código enviado por e-mail.

**Feito:**
- Login em duas etapas (`App\Livewire\Auth\Login`):
  - Etapa 1 valida e-mail/senha com `Hash::check`, com rate limit de 5 tentativas por e-mail/IP.
  - Etapa 2 envia um código de 6 dígitos por e-mail (`App\Mail\Auth\CodigoAcesso`) e exige a confirmação antes de autenticar.
  - Código armazenado com hash em `users.two_factor_code`, validade de 10 minutos, no máximo 5 tentativas e reenvio com intervalo de 60 segundos.
  - "Lembrar-me" só é aplicado depois da confirmação do código.
  - Sessão pendente é retomada ao atualizar a página; é possível voltar e reenviar o código.
- Recuperação de senha (`App\Livewire\Auth\ForgotPassword` e `ResetPassword`):
  - Envio do link via `Password::sendResetLink` e redefinição via `Password::reset`, mantendo o token do Laravel.
  - A redefinição grava a senha pelo mutator do model (hash único) e limpa o estado de 2FA. O usuário volta ao login para cumprir o 2FA.
- Confirmação de senha (`App\Livewire\Auth\ConfirmPassword`) para o middleware `password.confirm`.
- Layout de autenticação próprio em `resources/views/auth/layouts/app.blade.php` (Tailwind, marca da pousada, flash e Livewire).
- `User`: removido o mutator `setRememberTokenAttribute` (ele aplicava bcrypt no token e quebrava o "lembrar-me"); `senha` e os campos de 2FA foram adicionados ao `$hidden`; casts dos timestamps.
- Migration aditiva `2026_12_02_000000_add_two_factor_columns_to_users_table` (executada localmente).
- `config/auth.php`: bloco `two_factor` com `enabled`, `expire`, `resend` e `max_attempts`, configurável por `.env` (`AUTH_TWO_FACTOR_*`).
- Rotas substituídas: `login`, `logout`, `password.request`, `password.reset` e `password.confirm`. Removidas `Auth::routes()`, `register`, `password.email`/`password.update` e `verification.*`.
- Removidos os controllers antigos de auth (`LoginController`, `RegisterController`, `ForgotPasswordController`, `ResetPasswordController`, `ConfirmPasswordController`, `VerificationController`) e as views que estendiam `adminlte::auth.*`.
- `UserFactory` passou a usar a senha em texto (`'password'`) para o mutator aplicar o hash uma única vez.
- `ExampleTest` deixou de usar `RefreshDatabase`, evitando que a suíte apague o banco de desenvolvimento.
- Testes permanentes em `tests/Feature/Auth/AutenticacaoTest.php`.

**Arquivos:** `app/Livewire/Auth/{Login,ForgotPassword,ResetPassword,ConfirmPassword}.php`, `resources/views/livewire/auth/{login,forgot-password,reset-password,confirm-password}.blade.php`, `resources/views/auth/layouts/app.blade.php`, `app/Mail/Auth/CodigoAcesso.php`, `resources/views/emails/auth/codigo-acesso.blade.php`, `app/Http/Controllers/Auth/LogoutController.php`, `database/migrations/2026_12_02_000000_add_two_factor_columns_to_users_table.php`, `app/Models/User.php`, `config/auth.php`, `routes/web.php`, `tailwind.config.js`, `.env.example`, `database/factories/UserFactory.php`, `tests/Feature/ExampleTest.php`, `tests/Feature/Auth/AutenticacaoTest.php`, controllers/views antigos de auth (removidos).

**Testes:**
- `php artisan migrate --force` OK (colunas de 2FA adicionadas).
- `php artisan route:list` OK (`login`, `logout`, `password.request`, `password.reset`, `password.confirm`).
- `php artisan view:cache` OK.
- `npm run build` OK.
- `php artisan test` OK: 8 testes, 40 asserções (login + 2FA, código inválido, reenvio com throttle, recuperação/redefinição de senha, confirmação de senha e renderização das páginas).
- Validação manual via `curl`: `/login` responde 200 com título "Entrar · Pousada do Tié".
- Verificado que o "lembrar-me" grava token de 60 caracteres sem bcrypt.
- Observação de ambiente: rodar `view:cache`/testes como root no container cria views compiladas em `storage/framework/views` com dono `root`, o que gera HTTP 500 (`Permission denied`) quando o PHP-FPM (usuário `sail`) tenta regravá-las. Corrigido com `chown -R sail:sail storage/framework/views storage/logs bootstrap/cache`; preferir executar o artisan como `sail` (`docker compose exec -u sail laravel.test ...`).

**Pendências:**
- O envio do código depende do SMTP configurado; em caso de falha, o login é bloqueado e o usuário vê a mensagem de erro. Avaliar um fallback/log de auditoria em produção.
- O `config/adminlte.php` ainda é usado pelo sidebar/menu do painel novo. As views de auth do AdminLTE ficaram sem uso e podem ser removidas junto com o pacote quando o menu for migrado.
- `resources/views/admin/email/sendrecoverpass.blade.php` continua sem referências.
- A suíte usa o banco de desenvolvimento com `DatabaseTransactions`; configurar um banco de testes dedicado continua recomendado.


## 2026-12-02 — Tema público thema-2026 em Tailwind CSS + Livewire

**Objetivo:** criar um terceiro tema público (`thema-2026`) replicando o `default`, porém em Tailwind CSS + Livewire 3, mantendo as cores e o desenho do tema atual (amarelo `#fcff66`, verde `#3aa04e`/`#189049`, marrom `#b35954` e escuro `#1a2632`), e deixá-lo selecionável no painel.

**Decisões:**
- O tema é uma pasta nova em `resources/views/web/thema-2026`; o `WebController` já resolve o tema pelo campo `configuracoes.template`, então nenhuma rota pública foi alterada.
- Os formulários que usavam jQuery/AJAX (disponibilidade, pré-reserva, atendimento e avaliação) passaram a ser componentes Livewire, com validação no servidor e envio de e-mail pelos Mailables existentes.
- O CSS do site é compilado pelo Vite junto com o painel (`resources/css/site.css`), com a paleta `tie.*` adicionada ao `tailwind.config.js`.
- O tema é registrado no seletor de Configurações via migration idempotente (e também no `TemplateTableSeeder`).

**Feito:**
- Criadas as views `web/thema-2026`: `master/master`, parciais `cabecalho`/`rodape`, `home`, `acomodacoes/{index,acomodacao,reservar}`, `cliente/avaliacao`, `galerias`, `galeria`, `pagina`, `politica`, `atendimento`, `blog/{artigos,artigo}` e `feed`.
- Design replicado em Tailwind: barra superior/menu/rodapé amarelos, títulos em Droid Serif com destaque verde, botões verdes e links marrom; slider, depoimentos, comodidades e galerias com Alpine (sem jQuery).
- Componentes Livewire em `app/Livewire/Site`: `BuscaDisponibilidade`, `ReservaForm`, `ContatoForm` e `AvaliacaoForm` (honeypot, validação PT-BR e mensagens de sucesso).
- `ReservaForm` replica o fluxo antigo de `acomodacaoSend`: cria/atualiza cliente, gera código único e grava a reserva com status 1; `ContatoForm` e `AvaliacaoForm` reutilizam `Atendimento` e `AvaliacaoCriada`.
- `resources/css/site.css` e `vite.config.mjs` atualizados; imagens de apoio copiadas de `public/frontend/default/assets/images` para `public/frontend/thema-2026/assets/images`.
- Migration `2026_12_02_000100_add_thema_2026_template` garante o registro `thema-2026` em `templates`; `TemplateTableSeeder` também registra `default`, `thema-2024` e `thema-2026` de forma idempotente.
- Testes `tests/Feature/Thema2026Test.php` para renderização dos componentes, redirecionamento da busca, validação do contato e criação de reserva com e-mail fake.

**Arquivos:**
- `tailwind.config.js`, `vite.config.mjs`, `resources/css/site.css`
- `resources/views/web/thema-2026/**`
- `resources/views/livewire/site/**`
- `app/Livewire/Site/**`
- `public/frontend/thema-2026/assets/images/**`
- `database/migrations/2026_12_02_000100_add_thema_2026_template.php`, `database/seeders/TemplateTableSeeder.php`, `database/seeders/DatabaseSeeder.php`
- `tests/Feature/Thema2026Test.php`

**Testes:**
- `npm run build` OK (gera `assets/site-*.css`).
- `php artisan view:cache` OK.
- Com `configuracoes.template = thema-2026`: `/`, `/acomodacoes`, `/acomodacao/suite-vista-mar`, `/atendimento`, `/galerias`, `/galeria/{slug}` (com registro temporário), `/politica-de-privacidade`, `/blog`, `/avaliacao` e `/reservar` => 200.
- `php artisan test` OK (14 testes, 63 asserções), incluindo os 6 testes novos do tema.
- Configuração restaurada para `default` após os testes; o tema novo deve ser ativado em **Admin > Configurações > Tema**.

**Pendências:**
- Não há editor visual para o conteúdo HTML do tema; o conteúdo continua vindo do banco.
- O `feed.blade.php` do novo tema foi copiado do `default` e depende das mesmas variáveis do `RssFeedController`.
- O banco local tinha o registro `Tema-2024` (com “T”) que não corresponde à pasta `thema-2024`; o seeder passou a registrar também `thema-2024` correto. Avaliar remover/renomear `Tema-2024` em produção.
- O tema `default` continua ativo por padrão; para publicá-lo, selecionar `thema-2026` no painel e rodar `npm run build` no deploy (o workflow já executa).

## 2026-12-02 — Correção do tema "Tema-2024" (nome divergente da pasta)

**Objetivo:** corrigir o erro `View [web.Tema-2024.home] not found`, causado pelo campo `configuracoes.template` (e o registro em `templates`) estar como `Tema-2024` (T maiúsculo), enquanto a pasta real é `thema-2024`.

**Feito:**
- Migration `2026_12_02_000200_normaliza_nome_do_tema_2024`: renomeia `Tema-2024` → `thema-2024` (ou remove o duplicado, se o nome correto já existir) e atualiza `configuracoes.template`. A comparação é feita em PHP porque o MariaDB por padrão ignora maiúsculas/minúsculas.
- `TemplateTableSeeder` passou a remover o registro inválido `Tema-2024` após garantir o `thema-2024`.
- `AppServiceProvider`: o `$configuracoes` compartilhado nas views agora tem o `template` normalizado para uma pasta existente; se o valor for inválido, usa `default` e registra um aviso no log. Isso evita o erro mesmo em views antigas que montam `@extends("web.{$configuracoes->template}.master.master")`.
- `WebController` ganhou `temaAtual()` e `RssFeedController` a mesma validação, caindo para `default` quando a pasta não existe.
- Teste `tema invalido cai para default` em `tests/Feature/Thema2026Test.php`.

**Arquivos:** `database/migrations/2026_12_02_000200_normaliza_nome_do_tema_2024.php`, `database/seeders/TemplateTableSeeder.php`, `app/Providers/AppServiceProvider.php`, `app/Http/Controllers/Web/WebController.php`, `app/Http/Controllers/Web/RssFeedController.php`, `tests/Feature/Thema2026Test.php`.

**Testes:**
- `php artisan migrate` executou a normalização; o banco ficou com `default`, `thema-2024` e `thema-2026`.
- `php artisan test` OK (15 testes, 64 asserções).
- `/` e `/feed` => 200 com o tema ativo (`thema-2026` no momento do teste).

**Pendências:** nenhuma. O tema inválido não derruba mais o site; se voltar a acontecer, o log registra `Tema público inexistente, usando default`.

## 2026-12-02 — Ajuste do rodapé do thema-2026 (HTML escapado e tipografia)

**Objetivo:** corrigir o rodapé do `thema-2026`, que exibia as tags HTML da descrição (`&lt;p&gt;...`) e divergia da tipografia do tema default.

**Feito:**
- Refeito `resources/views/web/thema-2026/partials/rodape.blade.php`:
  - removida a saída de `$configuracoes->descricao` como texto escapado (era a origem das tags visíveis);
  - estrutura em selos (linha centralizada), contato (endereço, telefones, WhatsApp, e-mails, Wi-Fi e redes sociais) e navegação em duas colunas;
  - cores fiéis ao default: fundo amarelo `#fcff66`, texto `#6f3532`, títulos em preto;
  - tipografia aproximada do default: corpo em 13px/20px (Droid Sans) e títulos em Droid Serif com peso médio.
- Fonte passou a usar a API moderna do Google Fonts (`css2`) com `woff2` para Droid Sans, Droid Serif e Yellowtail; removida Great Vibes (não usada).
- Novo teste `rodape renderiza sem html escapado` em `tests/Feature/Thema2026Test.php`.

**Arquivos:** `resources/views/web/thema-2026/partials/rodape.blade.php`, `resources/views/web/thema-2026/master/master.blade.php`, `tests/Feature/Thema2026Test.php`.

**Testes:**
- `npm run build` OK (novo `site-*.css`).
- Rodapé renderizado sem `&lt;p&gt;`; `/` => 200.
- `php artisan test` OK (16 testes, 67 asserções).
- `php artisan view:cache` OK.

**Pendências:** nenhuma.

## 2026-12-02 — Corrige Mixed Content (URLs http) atrás de proxy HTTPS

**Objetivo:** resolver o bloqueio de Mixed Content nos formulários AJAX do tema `default` em produção: o `route('web.sendEmail')` era gerado como `http://` mesmo com o site em HTTPS, porque o Laravel não confiava no proxy (Traefik/Coolify + Cloudflare) e ignorava o `X-Forwarded-Proto`.

**Feito:**
- `app/Http/Middleware/TrustProxies.php`: `$proxies = '*'`, fazendo o Laravel ler `X-Forwarded-Proto`/`X-Forwarded-Host` e gerar URLs `https://`.
- Teste `rotas geram https quando proxy informa https` em `tests/Feature/Thema2026Test.php`, cobrindo `/atendimento` do tema `default`.
- Migrations pendentes de produção aplicadas em container (`two_factor`, `thema_2026`, normalização do tema 2024), resolvendo o 500 no login por falta de `two_factor_code`.

**Arquivos:** `app/Http/Middleware/TrustProxies.php`, `tests/Feature/Thema2026Test.php`.

**Testes:** `php artisan test` (a rodar completo após o commit) e validação na origem de produção de que `/atendimento` passa a gerar `https://.../sendEmail`.

**Pendências:** configurar `php artisan migrate --force` como Post Deployment Command no Coolify; ativar `thema-2026` em Admin → Configurações → Tema, se desejado.

## 2026-12-02 — Configuração de e-mail local (Mailpit) e destinatário do contato

**Objetivo:** corrigir o 500 no envio do formulário de atendimento em localhost, causado por `MAIL_MAILER=mailtrap` (mailer inexistente no Laravel) e ausência de `MAIL_HOST`/`MAIL_USERNAME`/`MAIL_PASSWORD`.

**Feito:**
- `.env` local (não versionado) ajustado para o **Mailpit** do Sail: `MAIL_MAILER=smtp`, `MAIL_HOST=mailpit`, `MAIL_PORT=1025`, `MAIL_ENCRYPTION=null`, `MAIL_FROM_ADDRESS="contato@pousadadotie.com.br"`.
- `config:clear`/`optimize:clear` executado para recarregar a configuração.
- `app/Mail/Web/Atendimento.php`: destinatário corrigido de `atendimento@ubatubatimes.com.br` (outro projeto) para `contato@pousadadotie.com.br`.
- Testado `GET /sendEmail` local: **200** e mensagem “✅ Contato via site” recebida no Mailpit (`http://localhost:8025`) para `contato@pousadadotie.com.br`.

**Arquivos:** `app/Mail/Web/Atendimento.php`, `.env` (local, não versionado).

**Testes:** envio local via endpoint e verificação no Mailpit; `php artisan optimize:clear` OK.

**Pendências:**
- Para usar Mailtrap em vez do Mailpit, configurar `MAIL_MAILER=smtp`, `MAIL_HOST` do Mailtrap (sandbox/live), `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` e `MAIL_ENCRYPTION=tls`. `MAILTRAP_HOST` sozinho não é lido pelo Laravel.
- Falhas de SMTP no tema `default` ainda retornam 500; avaliar `try/catch` no `SendEmailController` para devolver JSON de erro amigável.

## 2026-12-02 — Mailer `mailtrap` no Laravel e validação do Mailtrap local

**Objetivo:** fazer o projeto usar o Mailtrap (Email Sending/API SMTP) em vez do Mailpit, corrigindo o erro `Mailer [mailtrap] is not defined` e a autenticação SMTP.

**Feito:**
- `config/mail.php`: adicionado o mailer `mailtrap` (transport smtp) lendo `MAILTRAP_HOST`, `MAILTRAP_PORT`, `MAILTRAP_ENCRYPTION`, `MAILTRAP_USERNAME` e `MAILTRAP_PASSWORD`, com fallback da senha para `MAILTRAP_API_KEY` (no Mailtrap Sending o usuário é `api` e a senha é o token).
- `.env` local (não versionado): `MAIL_MAILER=mailtrap`, `MAILTRAP_HOST=live.smtp.mailtrap.io`, porta 587, TLS, usuário `api` e API key como senha.
- `config:clear`/`optimize:clear` executado.
- Teste `GET /sendEmail` local: autenticação no Mailtrap OK. O envio só passou com `MAIL_FROM_ADDRESS=suporte@informaticalivre.com.br`, porque o domínio `pousadadotie.com.br` ainda não está verificado no Mailtrap.
- Erro do Mailtrap com o domínio da pousada: `550 5.7.1 Sending from domain pousadadotie.com.br is not allowed`.

**Arquivos:** `config/mail.php`, `.env` (local, não versionado), `docs/historico.md`.

**Testes:** `GET /sendEmail` local com Mailtrap => 200 e JSON de sucesso usando remetente de domínio verificado.

**Pendências:**
- Verificar o domínio `pousadadotie.com.br` no Mailtrap (Sending Domains → DNS/SPF/DKIM) e então voltar `MAIL_FROM_ADDRESS` para `contato@pousadadotie.com.br`.
- Em produção (Coolify), cadastrar `MAILTRAP_HOST`, `MAILTRAP_PORT`, `MAILTRAP_USERNAME`, `MAILTRAP_PASSWORD`/`MAILTRAP_API_KEY` e `MAILTRAP_ENCRYPTION`; o código do mailer `mailtrap` precisa ser commitado e deployado.
