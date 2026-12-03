<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\AdminTrainingController;
use App\Http\Controllers\AdminPartnerController;
use App\Http\Controllers\AdminContactMessageController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminTrainingRegistrationController;
use App\Http\Controllers\TrainingRegistrationController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\McpController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureEntreprenariatAdmin;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Découverte et interaction par les agents : ces routes sont sans session
// ni cookie pour rester légères et consommables par des clients non navigateur.
Route::withoutMiddleware([
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
])->group(function () {
    Route::get('/sitemap.xml', [AgentController::class, 'sitemap'])->name('agent.sitemap');
    Route::get('/llms.txt', [AgentController::class, 'llms'])->name('agent.llms');
    Route::get('/index.md', [AgentController::class, 'markdownHome'])->name('agent.markdown.home');
    Route::get('/a-propos.md', [AgentController::class, 'markdownAbout'])->name('agent.markdown.about');
    Route::get('/formations.md', [AgentController::class, 'markdownTrainings'])->name('agent.markdown.trainings');
    Route::get('/partners.md', [AgentController::class, 'markdownPartners'])->name('agent.markdown.partners');
    Route::get('/contact.md', [AgentController::class, 'markdownContact'])->name('agent.markdown.contact');
    Route::get('/mentions.md', [AgentController::class, 'markdownMentions'])->name('agent.markdown.mentions');
    Route::get('/politique.md', [AgentController::class, 'markdownPolitique'])->name('agent.markdown.politique');

    // Serveur MCP en lecture seule et cartes de découverte.
    Route::post('/mcp', [McpController::class, 'handle'])->name('mcp.handle');
    Route::get('/mcp', [McpController::class, 'info'])->name('mcp.info');
    Route::options('/mcp', [McpController::class, 'preflight'])->name('mcp.preflight');
    Route::get('/.well-known/mcp/server-card.json', [McpController::class, 'serverCardLegacy'])->name('mcp.card.legacy');
    Route::get('/.well-known/mcp.json', [McpController::class, 'serverCardV1'])->name('mcp.card');
    Route::get('/.well-known/mcp', [McpController::class, 'serverCardV1'])->name('mcp.card.well-known');
    Route::get('/.well-known/mcp-server.json', [McpController::class, 'serverCardV1'])->name('mcp.card.server');
    Route::get('/.well-known/mcp/server.json', [McpController::class, 'serverCardV1'])->name('mcp.card.server-nested');
    Route::get('/mcp/server-card', [McpController::class, 'serverCard'])->name('mcp.card.alias');
    Route::get('/.well-known/ai-catalog.json', [McpController::class, 'aiCatalog'])->name('agent.ai-catalog');
});

// Alias anglais demandés par les agents, redirigés vers les pages françaises.
Route::redirect('/about', '/a-propos', 301)->name('about.alias');
Route::redirect('/terms', '/mentions', 301)->name('terms.alias');

Route::get('/partners', [PagesController::class, 'partners'])->name('partners.index');

Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
Route::post('/contact', [PagesController::class, 'contactSubmit'])->name('contact.submit');
Route::get('/a-propos', [PagesController::class, 'about'])->name('about');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::get('/mentions', [PagesController::class, 'mentions'])->name('mentions');
Route::get('/politique', [PagesController::class, 'politique'])->name('politique');

Route::get('/formations', [TrainingController::class, 'index'])->name('trainings.index');
Route::get('/formations/{slug}/inscription', [TrainingRegistrationController::class, 'create'])->name('trainings.register');
Route::post('/formations/{slug}/inscription', [TrainingRegistrationController::class, 'store'])->name('trainings.register.submit');
Route::get('/formations/{slug}.md', [AgentController::class, 'markdownTraining'])->name('agent.markdown.training');
Route::get('/formations/{slug}', [TrainingController::class, 'show'])->name('trainings.show');

Route::get('/galerie', function () {
    return view('galerie');
})->name('gallery');

// Admin — authentification
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');

Route::get('/admin/entreprenariat/login', [AdminAuthController::class, 'showEntreprenariatLogin'])->name('admin.entreprenariat.login');
Route::post('/admin/entreprenariat/login', [AdminAuthController::class, 'doEntreprenariatLogin'])->name('admin.entreprenariat.login.post');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::get('/admin/dashboard', function () {
    if (session('admin_role') === 'admin_entreprenariat') {
        return redirect()->route('admin.entreprenariat.dashboard');
    }

    session()->forget(['admin_id', 'admin_role', 'admin_name']);
    return redirect()->route('admin.login');
})->middleware(EnsureAdmin::class)->name('admin.dashboard');

// Admin — Entreprenariat
Route::prefix('admin/entreprenariat')->middleware(EnsureEntreprenariatAdmin::class)->group(function () {
    Route::get('/', [AdminDashboardController::class, 'entreprenariat'])->name('admin.entreprenariat.dashboard');

    Route::resource('trainings', AdminTrainingController::class, ['as'=>'admin'])->except(['show']);
    Route::resource('partners', AdminPartnerController::class, ['as'=>'admin'])->except(['show']);
    Route::get('registrations', [AdminTrainingRegistrationController::class, 'index'])->name('admin.registrations.index');
    Route::get('registrations/{registration}', [AdminTrainingRegistrationController::class, 'show'])->name('admin.registrations.show');
    Route::delete('registrations/{registration}', [AdminTrainingRegistrationController::class, 'destroy'])->name('admin.registrations.destroy');

    Route::get('messages', [AdminContactMessageController::class, 'index'])->name('admin.messages.index');
    Route::get('messages/{message}', [AdminContactMessageController::class, 'show'])->name('admin.messages.show');
    Route::post('messages/{message}/reply', [AdminContactMessageController::class, 'reply'])->name('admin.messages.reply');
    Route::patch('messages/{message}/toggle-read', [AdminContactMessageController::class, 'toggleRead'])->name('admin.messages.toggleRead');
    Route::delete('messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('admin.messages.destroy');
});
