# Pousada do Tié

Site institucional e painel de administração da Pousada do Tié. O sistema reúne o site público (acomodações, reservas, blog, notícias, galerias) e um CMS completo para gerenciar todo esse conteúdo.

## Stack

| Camada | Tecnologias |
| --- | --- |
| Back-end | PHP 8.1+, Laravel 10 |
| Painel administrativo | Livewire 3, Blade, AdminLTE 3 |
| Site público | Blade, Bootstrap 4, Tailwind CSS, jQuery |
| Build | Vite 5 |
| Banco de dados | MariaDB 10 |
| Arquivos | Cloudflare R2 (via driver S3 / Flysystem) |
| Editor de texto | Quill 2 |
| Integrações | Google Analytics 4 (`spatie/laravel-analytics`), sitemap (`spatie/laravel-sitemap`) |

## Funcionalidades

**Site público**

- Home, acomodações e fluxo de reserva
- Blog (artigos e categorias), notícias e páginas institucionais
- Galerias de fotos
- Pesquisa interna, formulários de contato e atendimento por WhatsApp
- Política de privacidade, sitemap e feed RSS

**Painel administrativo** (`/admin`, acesso autenticado com verificação em duas etapas por e-mail)

- Dashboard com visitas e sessões do Google Analytics 4
- Apartamentos (com galeria de fotos, capa e marca d'água)
- Reservas pendentes e finalizadas
- Avaliações de clientes
- Posts (artigos, notícias e páginas) e categorias
- Galerias, slides, selos e menus do site
- Newsletter: listas e e-mails cadastrados
- WhatsApp: listas e números
- Configurações gerais: identidade visual, SEO, política de privacidade, dados de contato
- Usuários, clientes e equipe
- Envio de e-mail em massa e geração do sitemap

## Requisitos

- PHP 8.1+ com as extensões padrão do Laravel (mbstring, openssl, pdo, tokenizer, xml, ctype, json, bcmath, fileinfo)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) 18+
- Docker (opcional, mas é como o ambiente de desenvolvimento está configurado via [Laravel Sail](https://laravel.com/docs/sail))

## Instalação

```bash
git clone git@github.com:informaticalivreoficial/tiepousada.git
cd tiepousada

cp .env.example .env
composer install
npm install

# Sobe os containers (aplicação, MariaDB, phpMyAdmin, Mailpit e Memcached)
docker compose up -d

./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
npm run dev
```

A aplicação fica em <http://localhost>. Serviços auxiliares:

| Serviço | URL |
| --- | --- |
| phpMyAdmin | <http://localhost:8080> |
| Mailpit (caixa de entrada local) | <http://localhost:8025> |

Para rodar sem Docker, execute o mesmo passo a passo com `php artisan` e aponte `DB_*` para um MySQL/MariaDB local.

## Variáveis de ambiente

Além das variáveis padrão do Laravel (`APP_*`, `DB_*`, `MAIL_*`, `SESSION_DRIVER`, `QUEUE_CONNECTION`), o projeto usa:

### Armazenamento

| Variável | Descrição |
| --- | --- |
| `FILESYSTEM_DRIVER` | Disco padrão. Use `s2` para Cloudflare R2 e `public` para disco local. |
| `R2_ACCOUNT_ID` | ID da conta Cloudflare; o endpoint é montado a partir dele. |
| `R2_ACCESS_KEY_ID` / `R2_SECRET_ACCESS_KEY` | Credenciais do token de API do R2. |
| `R2_BUCKET` | Nome do bucket. |
| `R2_REGION` | Região do R2; use `auto`. |
| `R2_URL` | URL pública dos arquivos (domínio customizado ou `r2.dev`). |
| `R2_ROOT` | Pasta raiz dos arquivos dentro do bucket. |

> `R2_ROOT` é aplicado por `config('filesystems.prefixo')` e já faz parte dos caminhos gravados no banco. Como o R2 não suporta ACLs, o acesso público é definido no bucket — não no disco. Não use `env()` fora dos arquivos de configuração: com `config:cache` ativo, `env()` retorna `null`.

### Autenticação em duas etapas

| Variável | Descrição |
| --- | --- |
| `AUTH_TWO_FACTOR_ENABLED` | Liga/desliga o envio do código por e-mail. |
| `AUTH_TWO_FACTOR_EXPIRE` | Validade do código, em minutos. |
| `AUTH_TWO_FACTOR_RESEND` | Intervalo mínimo para reenviar o código, em segundos. |
| `AUTH_TWO_FACTOR_MAX_ATTEMPTS` | Tentativas de validação permitidas. |

### Google Analytics

| Variável | Descrição |
| --- | --- |
| `ANALYTICS_PROPERTY_ID` | ID da propriedade do GA4 exibida no dashboard. |

As credenciais da service account ficam em `storage/app/analytics/service-account-credentials.json` e precisam de acesso de leitura à propriedade do GA4.

## Comandos úteis

```bash
./vendor/bin/sail up -d          # sobe os containers
./vendor/bin/sail down           # derruba os containers
./vendor/bin/sail artisan test   # roda a suíte de testes (PHPUnit 10)
./vendor/bin/sail artisan tinker # console interativo
npm run build                    # gera os assets de produção
```

Em deploy (ou sempre que alterar o `.env`):

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

## Estrutura do projeto

```
app/
├── Http/Controllers/Admin/     # ações pontuais do admin (sitemap, fotos de apartamentos)
├── Http/Controllers/Web/       # site público (home, blog, reservas, e-mail, WhatsApp)
├── Livewire/
│   ├── Admin/                  # um diretório por módulo do painel
│   └── Auth/                   # login, recuperação de senha, 2FA
├── Mail/                       # e-mails transacionais
└── Models/
config/filesystems.php          # disco s2 (Cloudflare R2) e prefixo dos arquivos
resources/views/web/            # temas do site público
resources/views/livewire/       # telas do painel e da autenticação
docs/historico.md               # histórico de decisões e tarefas do projeto
```

O painel usa componentes Livewire de página inteira: as rotas apontam direto para a classe (`Route::get('slides', SlideIndex::class)`), e os formulários ficam em `Form.php` ao lado do `Index.php` de cada módulo. O site público continua em controllers Blade tradicionais.

## Autores

- [@informaticalivreoficial](https://github.com/informaticalivreoficial)
- [@montanarirenato](https://www.instagram.com/montanarirenato)

## Suporte

Dúvidas e suporte: [suporte@informaticalivre.com.br](mailto:suporte@informaticalivre.com.br).

## Licença

[MIT](https://choosealicense.com/licenses/mit/)
