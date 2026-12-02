<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\{
    ApartamentoController,
    SitemapController
};
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Web\RssFeedController;
use App\Http\Controllers\Web\SendEmailController;
use App\Http\Controllers\Web\SendWhatsappController;
use App\Http\Controllers\Web\WebController;
use App\Livewire\Admin\Apartamentos\Form as ApartamentoForm;
use App\Livewire\Admin\Apartamentos\Index as ApartamentoIndex;
use App\Livewire\Admin\Avaliacoes\Form as AvaliacaoForm;
use App\Livewire\Admin\Avaliacoes\Index as AvaliacaoIndex;
use App\Livewire\Admin\Categorias\Form as CategoriaForm;
use App\Livewire\Admin\Categorias\Index as CategoriaIndex;
use App\Livewire\Admin\Configuracoes\Form as ConfiguracoesForm;
use App\Livewire\Admin\Dashboard;
use App\Livewire\Admin\Email\Enviar as EmailEnviar;
use App\Livewire\Admin\Email\Sucesso as EmailSucesso;
use App\Livewire\Admin\Galerias\Form as GaleriaForm;
use App\Livewire\Admin\Galerias\Index as GaleriaIndex;
use App\Livewire\Admin\Menus\Form as MenuForm;
use App\Livewire\Admin\Menus\Index as MenuIndex;
use App\Livewire\Admin\Newsletter\Emails\Form as NewsletterEmailForm;
use App\Livewire\Admin\Newsletter\Emails\Index as NewsletterEmailIndex;
use App\Livewire\Admin\Newsletter\Listas\Form as NewsletterListaForm;
use App\Livewire\Admin\Newsletter\Listas\Index as NewsletterListaIndex;
use App\Livewire\Admin\Posts\Form as PostForm;
use App\Livewire\Admin\Posts\Index as PostIndex;
use App\Livewire\Admin\Reservas\Form as ReservaForm;
use App\Livewire\Admin\Reservas\Index as ReservaIndex;
use App\Livewire\Admin\Selos\Form as SeloForm;
use App\Livewire\Admin\Selos\Index as SeloIndex;
use App\Livewire\Admin\Slides\Form as SlideForm;
use App\Livewire\Admin\Slides\Index as SlideIndex;
use App\Livewire\Admin\Usuarios\Form as UserForm;
use App\Livewire\Admin\Usuarios\Index as UserIndex;
use App\Livewire\Admin\Usuarios\Show as UserShow;
use App\Livewire\Admin\Whatsapp\Listas\Form as WhatsappListaForm;
use App\Livewire\Admin\Whatsapp\Listas\Index as WhatsappListaIndex;
use App\Livewire\Admin\Whatsapp\Numeros\Form as WhatsappNumeroForm;
use App\Livewire\Admin\Whatsapp\Numeros\Index as WhatsappNumeroIndex;
use App\Livewire\Auth\ConfirmPassword;
use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\ResetPassword;

Route::group(['namespace' => 'Web', 'as' => 'web.'], function () {

    /** Página Inicial */
    Route::get('/', [WebController::class, 'home'])->name('home');
    Route::match(['post', 'get'], '/fetchCity', [WebController::class, 'fetchCity'])->name('fetchCity');

    //**************************** Emails ********************************************/
    Route::match(['post', 'get'], '/avaliacao', [WebController::class, 'avaliacaoCliente'])->name('avaliacao');
    Route::get('/avaliacaoSend', [SendEmailController::class, 'avaliacaoSend'])->name('avaliacaoSend');
    Route::get('/atendimento', [WebController::class, 'atendimento'])->name('atendimento');
    Route::get('/sendEmail', [SendEmailController::class, 'sendEmail'])->name('sendEmail');
    Route::get('/sendNewsletter', [SendEmailController::class, 'sendNewsletter'])->name('sendNewsletter');
    Route::get('/acomodacaoSend', [SendEmailController::class, 'acomodacaoSend'])->name('acomodacaoSend');

    Route::get('/sendWhatsApp', [SendWhatsappController::class, 'sendWhatsapp'])->name('sendWhatsapp');
    
    //****************************** Blog ***********************************************/
    Route::get('/blog/artigo/{slug}', [WebController::class, 'artigo'])->name('blog.artigo');
    Route::get('/blog/categoria/{slug}', [WebController::class, 'categoria'])->name('blog.categoria');
    Route::get('/blog', [WebController::class, 'artigos'])->name('blog.artigos');
    Route::match(['post', 'get'], '/blog/pesquisar', [WebController::class, 'searchBlog'])->name('blog.searchBlog');

    //*************************************** Acomodações *******************************************/
    Route::get('/acomodacoes', [WebController::class, 'acomodacoes'])->name('acomodacoes');
    Route::get('/acomodacao/{slug}', [WebController::class, 'acomodacao'])->name('acomodacao');
    Route::match(['post', 'get'], '/reservar', [WebController::class, 'reservar'])->name('reservar');

    //*************************************** Páginas *******************************************/
    Route::get('/pagina/{slug}', [WebController::class, 'pagina'])->name('pagina');
    Route::get('/noticia/{slug}', [WebController::class, 'noticia'])->name('noticia');
    Route::get('/noticias', [WebController::class, 'noticias'])->name('noticias');
    Route::get('/noticias/categoria/{slug}', [WebController::class, 'categoria'])->name('noticia.categoria');
   
    //*************************************** Galerias *******************************************/
    Route::get('/galeria/{slug}', [WebController::class, 'galeria'])->name('galeria');
    Route::get('/galerias', [WebController::class, 'galerias'])->name('galerias');
    
    //** Pesquisa */
    Route::match(['post', 'get'], '/pesquisa', [WebController::class, 'pesquisa'])->name('pesquisa');
    Route::match(['post', 'get'], '/zapchat', [WebController::class, 'zapchat'])->name('zapchat');

    /** FEED */
    Route::get('feed', [RssFeedController::class, 'feed'])->name('feed');
    Route::get('/politica-de-privacidade', [WebController::class, 'politica'])->name('politica');
    Route::get('/sitemap', [WebController::class, 'sitemap'])->name('sitemap');

});

Route::prefix('admin')->middleware('auth')->group( function(){

    //******************************* Newsletter *********************************************/
    Route::get('listas/emails/categoria/{categoria}', NewsletterEmailIndex::class)->name('lista.newsletters');
    Route::get('listas/email/cadastrar', NewsletterEmailForm::class)->name('lista.newsletter.create');
    Route::get('listas/email/{id}/edit', NewsletterEmailForm::class)->name('listas.newsletter.edit');

    Route::get('listas', NewsletterListaIndex::class)->name('listas');
    Route::get('listas/cadastrar', NewsletterListaForm::class)->name('listas.create');
    Route::get('listas/{id}/editar', NewsletterListaForm::class)->name('listas.edit');

    //******************************* WhatsApp *********************************************/
    Route::get('whatsapp/listas', WhatsappListaIndex::class)->name('listas.whatsapp');
    Route::get('whatsapp/listas/cadastrar', WhatsappListaForm::class)->name('lista.whatsapp.create');
    Route::get('whatsapp/listas/{id}/editar', WhatsappListaForm::class)->name('lista.whatsapp.edit');

    Route::get('whatsapp/numeros/categoria/{categoria}', WhatsappNumeroIndex::class)->name('lista.numeros');
    Route::get('whatsapp/numero/cadastrar', WhatsappNumeroForm::class)->name('lista.numero.create');
    Route::get('whatsapp/numero/{id}/edit', WhatsappNumeroForm::class)->name('lista.numero.edit');

    //******************* Slides ************************************************/
    Route::get('slides', SlideIndex::class)->name('slides.index');
    Route::get('slides/create', SlideForm::class)->name('slides.create');
    Route::get('slides/{slide}/edit', SlideForm::class)->name('slides.edit');

    //******************** Sitemap *********************************************/
    Route::get('gerarxml', [SitemapController::class, 'gerarxml'])->name('admin.gerarxml');

    //******************** Configurações ***************************************/
    Route::get('configuracoes', ConfiguracoesForm::class)->name('configuracoes.editar');

    //********************* Categorias para Posts *******************************/
    Route::get('posts/categorias', CategoriaIndex::class)->name('categorias.index');
    Route::get('posts/categorias/create/{catpai?}', CategoriaForm::class)->name('categorias.create');
    Route::get('categorias/{categoria}/edit', CategoriaForm::class)->name('categorias.edit');

    //********************** Blog ************************************************/
    Route::get('posts/artigos', PostIndex::class)->name('posts.artigos')->defaults('secao', 'artigos');
    Route::get('posts/noticias', PostIndex::class)->name('posts.noticias')->defaults('secao', 'noticias');
    Route::get('posts/paginas', PostIndex::class)->name('posts.paginas')->defaults('secao', 'paginas');
    Route::get('posts/create', PostForm::class)->name('posts.create');
    Route::get('posts/{id}/edit', PostForm::class)->name('posts.edit');

    //*********************** Email **********************************************/
    Route::get('email/enviar-email', EmailEnviar::class)->name('email.send');
    Route::get('email/success', EmailSucesso::class)->name('email.success');

    //*********************** Usuários *******************************************/
    Route::get('usuarios', UserIndex::class)->name('users.index')->defaults('secao', 'clientes');
    Route::get('usuarios/time', UserIndex::class)->name('users.team')->defaults('secao', 'time');
    Route::get('usuarios/view/{id}', UserShow::class)->name('users.view');
    Route::get('usuarios/create', UserForm::class)->name('users.create');
    Route::get('usuarios/{id}/edit', UserForm::class)->name('users.edit');

    /** Avaliações */
    Route::get('avaliacoes', AvaliacaoIndex::class)->name('avaliacoes.index');
    Route::get('avaliacoes/create', AvaliacaoForm::class)->name('avaliacoes.create');
    Route::get('avaliacoes/{avaliacao}/edit', AvaliacaoForm::class)->name('avaliacoes.edit');

    //****************************** Selos *******************************************/
    Route::get('selos/{selo}/edit', SeloForm::class)->name('selos.edit');
    Route::get('selos/create', SeloForm::class)->name('selos.create');
    Route::get('/selos', SeloIndex::class)->name('selos.index');

    //****************************** Menu *******************************************/
    Route::get('menus', MenuIndex::class)->name('menus.index');
    Route::get('menus/create/{catpai?}', MenuForm::class)->name('menus.create');
    Route::get('menus/{menu}/edit', MenuForm::class)->name('menus.edit');

    //****************************** Galerias *******************************************/
    Route::get('galerias', GaleriaIndex::class)->name('galerias.index');
    Route::get('galerias/create', GaleriaForm::class)->name('galerias.create');
    Route::get('galerias/{galeria}/edit', GaleriaForm::class)->name('galerias.edit');

    /** Reservas */
    Route::get('reservas-pendentes', ReservaIndex::class)->name('reservas.pendentes')->defaults('secao', 'reservas-pendentes');
    Route::get('reservas-finalizadas', ReservaIndex::class)->name('reservas.finalizadas')->defaults('secao', 'reservas-finalizadas');
    Route::get('reservas/create', ReservaForm::class)->name('reservas.create');
    Route::get('reservas/{id}/edit', ReservaForm::class)->name('reservas.edit');

    /** Apartamentos */
    Route::get('apartamentos/marcadagua', [ApartamentoController::class, 'imageWatermark'])->name('apartamentos.marcadagua');
    Route::get('apartamentos/delete', [ApartamentoController::class, 'delete'])->name('apartamentos.delete');
    Route::delete('apartamentos/deleteon', [ApartamentoController::class, 'deleteon'])->name('apartamentos.deleteon');
    Route::post('apartamentos/image-set-cover', [ApartamentoController::class, 'imageSetCover'])->name('apartamentos.imageSetCover');
    Route::get('apartamentos/set-status', [ApartamentoController::class, 'apartamentoSetStatus'])->name('apartamentos.SetStatus');
    Route::delete('apartamentos/image-remove', [ApartamentoController::class, 'imageRemove'])->name('apartamentos.imageRemove');
    Route::put('apartamentos/{id}', [ApartamentoController::class, 'update'])->name('apartamentos.update');
    Route::get('apartamentos/{apartamento}/edit', ApartamentoForm::class)->name('apartamentos.edit');
    Route::get('apartamentos/create', ApartamentoForm::class)->name('apartamentos.create');
    Route::post('apartamentos/store', [ApartamentoController::class, 'store'])->name('apartamentos.store');
    Route::get('apartamentos', ApartamentoIndex::class)->name('apartamentos.index');

    //******************** Sitemap *********************************************/
    Route::get('gerarxml', [SitemapController::class, 'gerarxml'])->name('gerarxml');

    Route::get('/', Dashboard::class)->name('home');
});


/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
| Login com verificação em duas etapas por e-mail, recuperação de senha
| e confirmação de senha. As rotas mantêm os nomes usados pelo framework
| (login, logout, password.request, password.reset, password.confirm).
*/

Route::middleware('guest')->group(function () {
    Route::get('login', Login::class)->name('login');
    Route::get('password/reset', ForgotPassword::class)->name('password.request');
    Route::get('password/reset/{token}', ResetPassword::class)->name('password.reset');
});

Route::post('logout', [LogoutController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('password/confirm', ConfirmPassword::class)
    ->middleware('auth')
    ->name('password.confirm');
