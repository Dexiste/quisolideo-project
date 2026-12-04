<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    @php
      $defaultTitle = 'Éditions Qui Soli Deo — Formations, insertion et métiers';
      $defaultDescription = "Éditions Qui Soli Deo : formation professionnelle, insertion des jeunes en entreprise, édition et imprimerie au Bénin.";
      $pageTitle = trim(html_entity_decode($__env->yieldContent('title'), ENT_QUOTES, 'UTF-8')) ?: $defaultTitle;
      $pageDescription = trim(html_entity_decode($__env->yieldContent('meta_description'), ENT_QUOTES, 'UTF-8')) ?: $defaultDescription;
      $canonicalPath = request()->path() === '/' ? '/' : '/'.request()->path();
      $pageUrl = \App\Support\SiteProfile::url($canonicalPath);
      $isAdminSpace = request()->is('admin/*');
      $structuredData = $isAdminSpace ? null : app(\App\Support\StructuredData::class)->forRequest(request(), $pageTitle, $pageDescription);
      $markdownAlternate = $isAdminSpace ? null : match (request()->route()?->getName()) {
          'home' => \App\Support\SiteProfile::url('/index.md'),
          'about' => \App\Support\SiteProfile::url('/a-propos.md'),
          'trainings.index' => \App\Support\SiteProfile::url('/formations.md'),
          'trainings.show' => \App\Support\SiteProfile::url('/formations/'.rawurlencode((string) request()->route('slug')).'.md'),
          'partners.index' => \App\Support\SiteProfile::url('/partners.md'),
          'contact' => \App\Support\SiteProfile::url('/contact.md'),
          'mentions' => \App\Support\SiteProfile::url('/mentions.md'),
          'politique' => \App\Support\SiteProfile::url('/politique.md'),
          default => null,
      };
    @endphp
    @if(!$isAdminSpace)
      {{-- WebMCP : les outils sont enregistrés dès l'analyse de l'en-tête pour
           rester disponibles même si des ressources lourdes retardent le rendu. --}}
      <script>
        (function () {
          var tools = [
            {
              name: 'open_formations',
              title: 'Ouvrir le catalogue des formations',
              description: "Ouvre le catalogue des formations et programmes des Éditions Qui Soli Deo.",
              inputSchema: {
                type: 'object',
                properties: {},
                additionalProperties: false
              },
              execute: async function () {
                window.location.assign(new URL('/formations', window.location.origin).toString());
                return { content: [{ type: 'text', text: 'Catalogue des formations ouvert.' }] };
              }
            },
            {
              name: 'open_contact_form',
              title: 'Ouvrir le formulaire de contact',
              description: "Ouvre le formulaire de contact des Éditions Qui Soli Deo.",
              inputSchema: {
                type: 'object',
                properties: {},
                additionalProperties: false
              },
              execute: async function () {
                window.location.assign(new URL('/contact#formulaire', window.location.origin).toString());
                return { content: [{ type: 'text', text: 'Formulaire de contact ouvert.' }] };
              }
            }
          ];

          var prepared = [];

          function register(context) {
            if (!context) {
              return false;
            }

            var accepted = false;

            if (typeof context.registerTool === 'function') {
              tools.forEach(function (tool) {
                try {
                  var pending = context.registerTool(tool);

                  if (pending && typeof pending.catch === 'function') {
                    pending.catch(function () {});
                  }

                  accepted = true;
                } catch (error) {
                  try {
                    var retry = context.registerTool(tool, {});

                    if (retry && typeof retry.catch === 'function') {
                      retry.catch(function () {});
                    }

                    accepted = true;
                  } catch (error2) {
                    if (/already|duplicate|registered/i.test(String(error2))) {
                      accepted = true;
                    }
                  }
                }
              });
            }

            if (!accepted && typeof context.provideContext === 'function') {
              try {
                context.provideContext({ tools: tools });
                accepted = true;
              } catch (error) {
                // WebMCP indisponible : le site reste pleinement utilisable.
              }
            }

            return accepted;
          }

          function exposeTools() {
            var contexts = [];

            if (document.modelContext) {
              contexts.push(document.modelContext);
            }

            if (navigator.modelContext && contexts.indexOf(navigator.modelContext) === -1) {
              contexts.push(navigator.modelContext);
            }

            contexts.forEach(function (context) {
              if (prepared.indexOf(context) !== -1) {
                return;
              }

              if (register(context)) {
                prepared.push(context);
              }
            });
          }

          exposeTools();

          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', exposeTools, { once: true });
          }

          // Chrome peut exposer modelContext après le parsing initial : on
          // réessaie sans jamais bloquer le rendu ni le chargement.
          window.addEventListener('load', exposeTools, { once: true });
          window.addEventListener('pageshow', exposeTools, { once: true });
          [250, 1000, 3000].forEach(function (delay) {
            window.setTimeout(exposeTools, delay);
          });
        })();
      </script>
    @endif
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    @if(request()->is('admin/*'))
      <meta name="robots" content="noindex,nofollow">
    @endif
    <link rel="canonical" href="{{ $pageUrl }}">
    <link rel="sitemap" type="application/xml" href="{{ \App\Support\SiteProfile::url('/sitemap.xml') }}">
    <link rel="describedby" type="text/plain" href="{{ \App\Support\SiteProfile::url('/llms.txt') }}">
    <link rel="service-desc" type="application/mcp-server-card+json" href="{{ \App\Support\SiteProfile::url('/mcp/server-card') }}" title="MCP Server Card">
    @if($markdownAlternate)
      <link rel="alternate" type="text/markdown" href="{{ $markdownAlternate }}" title="Version Markdown">
    @endif
    @if($structuredData)
      <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Éditions Qui Soli Deo">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageUrl }}">
    <meta property="og:image" content="@yield('og_image', asset('assets/accueil.jpg'))">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/favicon-16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#0b4423">
    {{-- Les polices sont déclarées plus bas en font-display: swap. Les précharger
         retarde l'événement load sans bénéfice visible : on laisse le navigateur
         les charger en parallèle du rendu. --}}
    <link href="{{ asset('assets/vendor/bootstrap-5.3.0.purged.min.css') }}" rel="stylesheet">
    <style>
      @font-face{
        font-family:"Source Serif 4";font-style:normal;font-weight:200 900;font-display:swap;
        src:url("{{ asset('assets/fonts/source-serif-4-latin-var.woff2') }}") format("woff2");
        unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
      }
      @font-face{
        font-family:"Source Serif 4";font-style:normal;font-weight:200 900;font-display:swap;
        src:url("{{ asset('assets/fonts/source-serif-4-latin-ext-var.woff2') }}") format("woff2");
        unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
      }
      @font-face{
        font-family:"Source Serif 4";font-style:italic;font-weight:200 900;font-display:swap;
        src:url("{{ asset('assets/fonts/source-serif-4-italic-latin-var.woff2') }}") format("woff2");
        unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
      }
      @font-face{
        font-family:"Source Serif 4";font-style:italic;font-weight:200 900;font-display:swap;
        src:url("{{ asset('assets/fonts/source-serif-4-italic-latin-ext-var.woff2') }}") format("woff2");
        unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
      }
      @font-face{
        font-family:"Inter";font-style:normal;font-weight:400 900;font-display:swap;
        src:url("{{ asset('assets/fonts/inter-latin-var.woff2') }}") format("woff2");
        unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
      }
      @font-face{
        font-family:"Inter";font-style:normal;font-weight:400 900;font-display:swap;
        src:url("{{ asset('assets/fonts/inter-latin-ext-var.woff2') }}") format("woff2");
        unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
      }
      :root{--brand-green:#1f8f4a;--brand-dark:#0f5d2a}
      *{box-sizing:border-box}
      html{scroll-behavior:smooth}
      html, body{max-width:100%;overflow-x:hidden}
      body{font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        min-height:100vh;display:flex;flex-direction:column;
        font-optical-sizing:auto;
        -webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale
      }
      .page-content{flex:1 0 auto;overflow-x:clip}
      .navbar-brand img{height:36px}

      /* Header / Navbar */
      .site-nav{
        position:sticky;top:0;z-index:1040;
        padding:.68rem 0;
        color:#fff;
        border-bottom:1px solid rgba(255,255,255,0.12);
        background:
          linear-gradient(180deg,
            color-mix(in srgb, var(--brand-green) 90%, black 10%),
            color-mix(in srgb, var(--brand-dark) 88%, black 12%)
          );
        transition:padding .28s ease, box-shadow .28s ease, border-color .28s ease, background .28s ease;
        animation:navBarIn .5s cubic-bezier(.2,.7,.2,1) both;
      }
      .site-nav.scrolled{
        padding:.68rem 0;
        border-bottom-color:rgba(255,255,255,0.18);
        box-shadow:0 12px 34px rgba(5,20,12,0.26);
      }
      @keyframes navBarIn{
        from{opacity:0;transform:translateY(-12px)}
        to{opacity:1;transform:translateY(0)}
      }
      @supports ((backdrop-filter: blur(10px)) or (-webkit-backdrop-filter: blur(10px))){
        .site-nav{
          background:linear-gradient(180deg,
            color-mix(in srgb, var(--brand-green) 84%, transparent 16%),
            color-mix(in srgb, var(--brand-dark) 80%, transparent 20%)
          );
          backdrop-filter:blur(14px);
          -webkit-backdrop-filter:blur(14px);
        }
      }

      .site-nav .navbar-brand{display:flex;align-items:center;gap:.62rem;color:#fff;text-decoration:none;padding:.1rem 0;min-width:0}
      .site-nav .navbar-brand:hover{color:#fff}
      .site-nav .brand-mark{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;
        width:46px;height:46px;border-radius:13px;
        padding:5px;
        background:linear-gradient(150deg,#0b4423 0%,#052914 100%);
        border:1px solid rgba(242,215,154,0.55);
        box-shadow:0 10px 24px rgba(5,20,12,0.30), inset 0 1px 0 rgba(255,255,255,0.10);
        transition:transform .22s ease, box-shadow .22s ease, border-color .2s ease;
      }
      .site-nav .navbar-brand:hover .brand-mark{
        border-color:rgba(242,215,154,0.95);
        transform:translateY(-1px);
        box-shadow:0 14px 30px rgba(5,20,12,0.36), inset 0 1px 0 rgba(255,255,255,0.16);
      }
      .site-nav .brand-logo{
        width:100%;
        height:100%;
        object-fit:contain;
        display:block;
        filter:contrast(1.08) saturate(1.1) brightness(1.03);
      }
      .site-nav .brand-text{display:flex;align-items:center;min-width:0}
      .site-nav .brand-title{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.12rem;font-weight:600;line-height:1.1;letter-spacing:-.012em;
        color:#fff;white-space:nowrap;
      }

      .site-nav .navbar-toggler{
        width:44px;height:44px;padding:0;
        border:1px solid rgba(255,255,255,0.26);
        border-radius:12px;
        background:rgba(255,255,255,0.08);
        box-shadow:0 16px 40px rgba(11,17,24,0.16);
      }
      .site-nav .navbar-toggler:focus{box-shadow:0 0 0 .2rem rgba(255,255,255,0.24)}
      .site-nav .navbar-toggler-icon{
        width:18px;height:2px;background:#fff;position:relative;display:inline-block;
        border-radius:999px;vertical-align:middle;
      }
      .site-nav .navbar-toggler-icon::before,
      .site-nav .navbar-toggler-icon::after{
        content:'';position:absolute;left:0;width:18px;height:2px;background:#fff;border-radius:999px;
        transition:transform .25s ease, top .25s ease;
      }
      .site-nav .navbar-toggler-icon::before{top:-6px}
      .site-nav .navbar-toggler-icon::after{top:6px}
      .site-nav .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon{background:transparent}
      .site-nav .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::before{top:0;transform:rotate(45deg)}
      .site-nav .navbar-toggler[aria-expanded="true"] .navbar-toggler-icon::after{top:0;transform:rotate(-45deg)}

      .site-nav .site-nav-links{display:flex;align-items:center;gap:.15rem;margin-left:auto}
      .site-nav .site-nav-link{
        position:relative;
        color:rgba(255,255,255,0.9);
        padding:.55rem .85rem;
        border:0;
        background:none;
        font-weight:750;
        text-decoration:none;
        line-height:1.2;
        transition:color .2s ease;
      }
      .site-nav .site-nav-link::after{
        content:'';position:absolute;left:.85rem;right:.85rem;bottom:.18rem;height:2px;
        border-radius:2px;
        background:linear-gradient(90deg,#f2d79a,rgba(242,215,154,.35));
        transform:scaleX(0);transform-origin:left center;
        transition:transform .28s cubic-bezier(.2,.7,.2,1);
      }
      .site-nav .site-nav-link:hover{color:#fff;background:none}
      .site-nav .site-nav-link:focus-visible{color:#fff;background:none;outline:2px solid rgba(242,215,154,.7);outline-offset:2px}
      .site-nav .site-nav-link:hover::after,
      .site-nav .site-nav-link:focus-visible::after{transform:scaleX(1)}
      .site-nav .site-nav-link.is-active{color:#fff;background:none;font-weight:850}
      .site-nav .site-nav-link.is-active::after{transform:scaleX(1)}
      .site-nav .navbar-collapse.show{animation:navPanelIn .3s cubic-bezier(.2,.7,.2,1) both}
      @keyframes navPanelIn{
        from{opacity:0;transform:translateY(-8px)}
        to{opacity:1;transform:translateY(0)}
      }
      .site-nav.site-nav--admin,
      .site-nav.site-nav--admin.scrolled{
        position:fixed;
        left:0;
        right:0;
        padding:.58rem 0;
        top:0;
        z-index:1100;
      }

      .site-nav .site-nav-actions{display:flex;align-items:center;gap:.15rem}

      @media (max-width:991px){
        .site-nav{padding:.55rem 0}
        .site-nav .navbar-brand{margin-left:-.35rem}
        .site-nav .brand-mark{width:42px;height:42px;border-radius:12px;padding:4px}
        .site-nav .brand-title{font-size:1.04rem}
        .site-nav .navbar-collapse{
          margin-top:.7rem;
          padding:.85rem;
          border-radius:16px;
          border:1px solid rgba(255,255,255,0.16);
          background:rgba(8,15,22,0.32);
          box-shadow:0 24px 66px rgba(11,17,24,0.22);
        }
        .site-nav .site-nav-links{flex-direction:column;align-items:stretch;gap:.15rem}
        .site-nav .site-nav-link{display:block;width:100%;padding:.78rem .82rem}
        .site-nav .site-nav-link::after{left:.82rem;right:.82rem;bottom:.5rem}
        .site-nav .site-nav-actions{margin-top:.5rem;padding-top:.65rem;border-top:1px solid rgba(255,255,255,0.12);display:grid;grid-template-columns:1fr;gap:.45rem}
      }

      @media (min-width:992px){
        .site-nav .navbar-collapse{display:flex!important;align-items:center;gap:.4rem}
        .site-nav .navbar-brand{margin-left:-.85rem}
      }

      @media (max-width:399.98px){
        .site-nav .brand-mark{width:38px;height:38px;border-radius:11px;padding:3px}
        .site-nav .brand-title{font-size:.97rem}
      }

      @media (prefers-reduced-motion: reduce){
        .site-nav, .site-nav *{transition:none!important;animation:none!important}
      }

      /* Admin */
      .admin-shell{max-width:1120px}
      .admin-page-head{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:.9rem;
        flex-wrap:wrap;
      }
      .admin-eyebrow{
        font-size:.74rem;
        font-weight:900;
        text-transform:uppercase;
        letter-spacing:.13em;
        color:rgba(15,93,42,0.75);
      }
      .admin-title{
        margin:0;
        font-size:clamp(1.26rem,2.2vw,1.8rem);
        line-height:1.15;
        color:var(--brand-dark);
        font-weight:900;
        letter-spacing:-.01em;
      }
      .admin-sub{color:#506456;line-height:1.55}
      .admin-card,
      .admin-kpi-card,
      .admin-action-card,
      .admin-list-item,
      .admin-empty{
        border-radius:16px;
        background:#fff;
        border:1px solid rgba(31,143,74,0.14);
        box-shadow:0 16px 42px rgba(11,17,24,0.06);
      }
      .admin-kpi-card{padding:.9rem .95rem}
      .admin-kpi-card p{margin:0;color:#5b6e61;font-size:.8rem;font-weight:700}
      .admin-kpi-card strong{display:block;color:var(--brand-dark);font-size:1.34rem;font-weight:900;line-height:1.1;margin-top:.2rem}
      .admin-action-card{padding:1rem 1rem}
      .admin-action-card h2,
      .admin-list-item h2,
      .admin-card-title{
        margin:0;
        font-size:1rem;
        color:var(--brand-dark);
        font-weight:900;
      }
      .admin-action-card p,
      .admin-list-item p{
        margin:.28rem 0 0;
        color:#55685b;
        line-height:1.55;
      }
      .admin-list{display:grid;gap:.7rem}
      .admin-list-item{
        padding:.85rem .9rem;
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:.8rem;
      }
      .admin-empty{padding:1rem;color:#55685b}
      .admin-actions-inline{display:flex;align-items:center;gap:.42rem;flex-wrap:wrap}
      .admin-filter{display:flex;align-items:center;gap:.55rem;flex-wrap:wrap}
      .admin-filter .form-control{max-width:360px}
      .admin-filter .form-select{max-width:220px}
      .admin-filter--wide .form-control{max-width:320px}
      .admin-pill-btn{border-radius:999px;font-weight:800;padding:.33rem .66rem}
      .admin-thumb{
        width:54px;
        height:54px;
        object-fit:cover;
        border-radius:12px;
        border:1px solid rgba(31,143,74,0.12);
      }
      .admin-thumb--empty{display:inline-block;background:rgba(31,143,74,0.08)}
      .admin-data-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.75rem}
      .admin-data-grid span{display:block;font-size:.75rem;text-transform:uppercase;letter-spacing:.08em;color:#698072;font-weight:800}
      .admin-data-grid strong{display:block;color:#213126;line-height:1.5;font-size:.95rem}
      .admin-subtitle{margin:0;color:var(--brand-dark);font-size:.92rem;font-weight:850}
      .admin-note-block{margin-top:.5rem;white-space:pre-wrap;line-height:1.68;color:#243429}
      .admin-preview-image{
        width:220px;
        max-width:100%;
        max-height:150px;
        object-fit:cover;
        border-radius:12px;
        border:1px solid rgba(31,143,74,0.16);
      }
      .admin-preview-image--contain{object-fit:contain;background:#fff}
      .admin-gallery-thumbs{display:flex;flex-wrap:wrap;gap:.4rem}
      .admin-gallery-thumbs img{
        width:90px;
        height:70px;
        border-radius:10px;
        object-fit:cover;
        border:1px solid rgba(31,143,74,0.14);
      }
      .admin-media-item{
        display:grid;
        grid-template-columns:220px 1fr;
        gap:.8rem;
        padding:.65rem;
        border:1px solid rgba(31,143,74,0.14);
        border-radius:12px;
        background:linear-gradient(180deg, rgba(31,143,74,0.03), #fff);
      }
      .admin-media-item video{
        width:100%;
        height:130px;
        border-radius:10px;
        background:#000;
        object-fit:cover;
      }
      .admin-workspace{
        display:grid;
        grid-template-columns:260px minmax(0,1fr);
        gap:1rem;
        align-items:start;
      }
      .admin-sidebar{
        position:sticky;
        top:88px;
        border-radius:18px;
        border:1px solid rgba(31,143,74,0.16);
        background:linear-gradient(180deg, #ffffff, #f8fcf9);
        box-shadow:0 18px 44px rgba(11,17,24,0.08);
        padding:.92rem;
      }
      .admin-sidebar-head{padding:.2rem .2rem .7rem}
      .admin-sidebar-user{font-size:.84rem;color:#5a6e61}
      .admin-sidebar-user strong{display:block;color:var(--brand-dark);font-weight:900;line-height:1.25}
      .admin-sidebar-menu{display:grid;gap:.32rem;margin-top:.4rem}
      .admin-sidebar-link{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:.6rem;
        text-decoration:none;
        color:#304337;
        font-weight:800;
        font-size:.9rem;
        border-radius:12px;
        border:1px solid transparent;
        padding:.52rem .62rem;
        transition:all .2s ease;
      }
      .admin-sidebar-link:hover{
        color:var(--brand-dark);
        border-color:rgba(31,143,74,0.2);
        background:rgba(31,143,74,0.06);
      }
      .admin-sidebar-link.is-active{
        color:var(--brand-dark);
        border-color:rgba(31,143,74,0.3);
        background:rgba(31,143,74,0.12);
      }
      .admin-sidebar-link span:last-child{font-size:.78rem;color:#6a7e71}
      .admin-main-panel{
        border-radius:18px;
        border:1px solid rgba(31,143,74,0.14);
        background:#fff;
        box-shadow:0 18px 44px rgba(11,17,24,0.06);
        padding:1rem;
      }
      .admin-kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.7rem}
      .admin-quick-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.7rem}
      .admin-quick-link{
        display:block;
        text-decoration:none;
        border-radius:14px;
        border:1px solid rgba(31,143,74,0.15);
        background:linear-gradient(180deg, #ffffff, #f8fcf9);
        padding:.85rem;
        color:#2e4035;
      }
      .admin-quick-link:hover{border-color:rgba(31,143,74,0.3);color:var(--brand-dark)}
      .admin-quick-link strong{display:block;font-weight:900;color:var(--brand-dark)}
      .admin-quick-link span{display:block;font-size:.86rem;color:#5a6e61;margin-top:.18rem}
      .admin-section-title{margin:0;color:var(--brand-dark);font-size:1.03rem;font-weight:900}
      .admin-entre-panel{
        background:
          radial-gradient(1200px 260px at 95% -10%, rgba(31,143,74,0.08), transparent 60%),
          radial-gradient(900px 220px at -15% 0%, rgba(15,93,42,0.06), transparent 58%),
          #fff;
      }
      .admin-entre-hero{
        display:flex;
        align-items:flex-start;
        justify-content:space-between;
        gap:1rem;
        flex-wrap:wrap;
        padding:.95rem;
        border-radius:16px;
        border:1px solid rgba(31,143,74,0.15);
        background:linear-gradient(135deg, rgba(31,143,74,0.1), rgba(255,255,255,0.96));
      }
      .admin-entre-hero-badges{display:flex;gap:.5rem;flex-wrap:wrap}
      .admin-entre-hero-badges span{
        display:inline-flex;
        align-items:center;
        padding:.35rem .62rem;
        border-radius:999px;
        font-size:.78rem;
        font-weight:800;
        color:#224234;
        border:1px solid rgba(31,143,74,0.24);
        background:rgba(255,255,255,0.84);
      }
      .admin-entre-stats-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.72rem}
      .admin-entre-stat-card{
        display:flex;
        align-items:flex-start;
        gap:.65rem;
        border-radius:14px;
        border:1px solid rgba(31,143,74,0.15);
        background:linear-gradient(180deg, #ffffff, #f9fcfa);
        padding:.78rem;
        box-shadow:0 14px 36px rgba(11,17,24,0.05);
      }
      .admin-entre-stat-icon{
        width:34px;
        height:34px;
        border-radius:10px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        font-size:.64rem;
        font-weight:900;
        color:#134a2f;
        background:rgba(31,143,74,0.16);
        border:1px solid rgba(31,143,74,0.24);
        flex:0 0 auto;
      }
      .admin-entre-stat-body p{margin:0;color:#5b7062;font-size:.76rem;font-weight:800}
      .admin-entre-stat-body strong{display:block;margin-top:.1rem;line-height:1.1;color:var(--brand-dark);font-size:1.52rem;font-weight:900}
      .admin-entre-stat-body small{display:block;margin-top:.08rem;color:#708679;font-size:.76rem}
      .admin-entre-note{font-size:.8rem;font-weight:700;color:#5f7467}
      .admin-entre-actions-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.72rem}
      .admin-entre-action-card{
        display:block;
        text-decoration:none;
        border-radius:14px;
        border:1px solid rgba(31,143,74,0.15);
        background:linear-gradient(180deg, #ffffff, #f8fcf9);
        box-shadow:0 14px 32px rgba(11,17,24,0.05);
        padding:.9rem;
        color:#2d4135;
        transition:transform .2s ease, border-color .2s ease, box-shadow .2s ease;
      }
      .admin-entre-action-card:hover{
        transform:translateY(-2px);
        border-color:rgba(31,143,74,0.3);
        box-shadow:0 18px 34px rgba(11,17,24,0.08);
        color:#1b3226;
      }
      .admin-entre-action-top{display:flex;align-items:center;justify-content:space-between;gap:.5rem}
      .admin-entre-action-top strong{font-size:1.05rem;color:var(--brand-dark);font-weight:900;line-height:1.2}
      .admin-entre-action-top span{font-size:.76rem;font-weight:900;color:#55786a}
      .admin-entre-action-card p{margin:.38rem 0 .55rem;color:#546a5d;line-height:1.58}
      .admin-entre-action-link{display:inline-flex;font-size:.82rem;font-weight:900;color:var(--brand-dark)}
      .admin-train-toolbar{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:.7rem;
        flex-wrap:wrap;
      }
      .admin-search-box{
        display:flex;
        align-items:center;
        gap:.46rem;
        flex-wrap:wrap;
      }
      .admin-search-field{
        width:min(460px, 100%);
        display:flex;
        align-items:center;
        gap:.5rem;
        border-radius:12px;
        border:1px solid rgba(31,143,74,0.2);
        background:#fff;
        box-shadow:0 10px 26px rgba(11,17,24,0.05);
        padding:.32rem .5rem;
      }
      .admin-search-field svg{color:#5d7868;flex:0 0 auto}
      .admin-search-field input{
        border:0!important;
        box-shadow:none!important;
        padding:.28rem .1rem;
        background:transparent;
      }
      .admin-search-field:focus-within{
        border-color:rgba(31,143,74,0.38);
        box-shadow:0 0 0 .16rem rgba(31,143,74,0.12);
      }
      .admin-add-btn{
        width:40px;
        height:40px;
        border-radius:12px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding:0;
      }
      .admin-list-item--training{
        padding:.62rem;
        transition:border-color .2s ease, box-shadow .2s ease;
        display:flex;
        flex-direction:column;
        align-items:stretch;
        justify-content:space-between;
        gap:.58rem;
        min-height:256px;
        border-radius:18px;
        overflow:hidden;
        background:linear-gradient(180deg, #ffffff, #f8fcfa);
      }
      .admin-list-item--training:hover{
        border-color:rgba(31,143,74,0.3);
        box-shadow:0 18px 36px rgba(11,17,24,0.08);
      }
      .admin-list--trainings{
        display:grid;
        grid-template-columns:repeat(3, minmax(0, 1fr));
        gap:.72rem;
      }
      .admin-training-cover{
        position:relative;
        height:108px;
        border-radius:14px;
        background:
          radial-gradient(120px 60px at 80% 10%, rgba(255,255,255,0.26), transparent 70%),
          linear-gradient(125deg, rgba(31,143,74,0.95), rgba(15,93,42,0.9));
        background-size:cover;
        background-position:center;
        border:1px solid rgba(31,143,74,0.14);
        overflow:hidden;
      }
      .admin-training-cover::after{
        content:'';
        position:absolute;
        inset:0;
        background:linear-gradient(180deg, rgba(8,20,15,0.08), rgba(8,20,15,0.26));
      }
      .admin-training-main h2{
        font-size:1.02rem;
        line-height:1.25;
        margin:0 .18rem;
        display:-webkit-box;
        -webkit-line-clamp:2;
        -webkit-box-orient:vertical;
        overflow:hidden;
      }
      .admin-training-main p{
        margin:.34rem .18rem 0;
        color:#5a6d60;
        line-height:1.44;
        display:-webkit-box;
        -webkit-line-clamp:3;
        -webkit-box-orient:vertical;
        overflow:hidden;
        font-size:.9rem;
      }
      .admin-actions-inline--training{
        justify-content:flex-end;
        padding:.42rem .12rem .02rem;
        border-top:1px solid rgba(31,143,74,0.12);
      }
      .admin-icon-btn{
        width:36px;
        height:36px;
        padding:0;
        border-radius:10px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        border:1px solid rgba(31,143,74,0.24);
        background:#fff;
        color:#2e4035;
      }
      .admin-icon-btn:hover{background:rgba(31,143,74,0.08);border-color:rgba(31,143,74,0.34);color:var(--brand-dark)}
      .admin-icon-btn--edit{background:rgba(31,143,74,0.08);border-color:rgba(31,143,74,0.34)}
      .admin-icon-btn--delete{color:#bf1d32;border-color:rgba(191,29,50,0.35)}
      .admin-icon-btn--delete:hover{background:rgba(191,29,50,0.08);border-color:rgba(191,29,50,0.5);color:#9d1226}
      .admin-global-sidebar{
        position:fixed;
        top:86px;
        left:14px;
        width:248px;
        z-index:1030;
        border-radius:16px;
        border:1px solid rgba(31,143,74,0.16);
        background:linear-gradient(180deg, #ffffff, #f7fbf8);
        box-shadow:0 20px 46px rgba(11,17,24,0.1);
        padding:.8rem;
      }
      .admin-global-head{padding:.18rem .2rem .62rem}
      .admin-global-name{display:block;color:var(--brand-dark);font-weight:900;line-height:1.2}
      .admin-global-role{display:block;color:#607468;font-size:.8rem}
      .admin-global-nav{display:grid;gap:.3rem}
      .admin-global-link{
        text-decoration:none;
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:.55rem;
        color:#2f4236;
        font-size:.89rem;
        font-weight:800;
        border-radius:11px;
        border:1px solid transparent;
        padding:.5rem .6rem;
        transition:all .2s ease;
      }
      .admin-global-link:hover{
        color:var(--brand-dark);
        border-color:rgba(31,143,74,0.2);
        background:rgba(31,143,74,0.06);
      }
      .admin-global-link.is-active{
        color:var(--brand-dark);
        border-color:rgba(31,143,74,0.3);
        background:rgba(31,143,74,0.12);
      }
      .admin-global-link small{color:#6b8073;font-size:.74rem}
      .admin-global-actions{display:grid;gap:.38rem;margin-top:.65rem}
      .page-content--admin{padding-top:86px}
      .page-content--admin-entre{padding-left:278px}
      @media (max-width:767px){
        .admin-list-item{align-items:flex-start;flex-direction:column}
        .admin-actions-inline{width:100%}
        .admin-data-grid{grid-template-columns:1fr}
        .admin-filter .form-control,
        .admin-filter .form-select{max-width:none;width:100%}
        .admin-media-item{grid-template-columns:1fr}
      }
      @media (max-width:991px){
        .admin-global-sidebar{
          position:static;
          width:auto;
          margin:.75rem .75rem 0;
        }
        .admin-global-nav{display:flex;gap:.42rem;overflow-x:auto;padding-bottom:.1rem}
        .admin-global-link{flex:0 0 auto}
        .page-content--admin{padding-top:78px}
        .page-content--admin-entre{padding-left:0}
        .admin-entre-stats-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .admin-entre-actions-grid{grid-template-columns:1fr}
        .admin-search-field{width:100%}
        .admin-workspace{grid-template-columns:1fr}
        .admin-sidebar{
          position:static;
          padding:.72rem;
        }
        .admin-sidebar-menu{
          display:flex;
          flex-wrap:nowrap;
          overflow-x:auto;
          gap:.44rem;
          padding-bottom:.1rem;
        }
        .admin-sidebar-link{flex:0 0 auto}
        .admin-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .admin-quick-grid{grid-template-columns:1fr}
        .admin-list--trainings{grid-template-columns:repeat(2, minmax(0, 1fr))}
      }
      @media (max-width:575px){
        .admin-entre-stats-grid{grid-template-columns:1fr}
        .admin-list--trainings{grid-template-columns:1fr}
      }

      /* ===== Home v2 ===== */
      .hp-page{
        --hp-ink:#14231b;
        --hp-soft:#4b5f53;
        --hp-paper:#fbf9f3;
        --hp-line:rgba(20,35,27,0.12);
        --hp-gold:#b28a3d;
        background:var(--hp-paper);
        color:var(--hp-ink);
      }
      .hp-page [id]{scroll-margin-top:104px}
      @media (max-width:575.98px){
        .hp-page [id]{scroll-margin-top:88px}
      }
      .hp-page .container{max-width:1160px}
      .hp-section{padding:clamp(3rem,5.6vw,4.7rem) 0}
      .hp-head{
        display:flex;align-items:flex-end;justify-content:space-between;
        gap:1.4rem;flex-wrap:wrap;margin-bottom:clamp(1.6rem,3vw,2.4rem);
      }
      .hp-kicker{
        display:inline-flex;align-items:center;gap:.55rem;
        font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;
        color:var(--brand-dark);
      }
      .hp-kicker::before{content:"";width:26px;height:1px;background:var(--hp-gold)}
      .hp-h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.7rem,3.1vw,2.5rem);
        line-height:1.12;letter-spacing:-.02em;font-weight:600;
        margin:.65rem 0 0;color:var(--hp-ink);
      }
      .hp-h2 em{font-style:italic;color:var(--brand-dark)}
      .hp-lead{color:var(--hp-soft);line-height:1.75;max-width:64ch}
      .hp-link{
        display:inline-flex;align-items:center;gap:.4rem;
        font-weight:750;color:var(--brand-dark);text-decoration:none;
        border-bottom:1px solid rgba(31,143,74,.35);padding-bottom:.15rem;
        transition:gap .2s ease,border-color .2s ease;
      }
      .hp-link:hover{gap:.65rem;border-color:var(--brand-dark)}

      /* Bannière — image de fond plein cadre + voile pour la lisibilité */
      .hero{
        position:relative;isolation:isolate;overflow:hidden;
        display:flex;align-items:center;
        min-height:clamp(470px, 54vw, 660px);
        padding:clamp(2.6rem, 5vw, 4.4rem) 0;
        background-color:#0a2f1a;
        background-image:url('/assets/accueil.jpg');
        background-size:cover;
        background-position:center 42%;
        background-repeat:no-repeat;
      }
      @supports (background-image: image-set(url("/assets/accueil.webp") type("image/webp"))){
        .hero{
          background-image:image-set(
            url('/assets/accueil.webp') type('image/webp'),
            url('/assets/accueil.jpg') type('image/jpeg')
          );
        }
      }
      .hero::before{
        content:'';position:absolute;inset:0;z-index:0;pointer-events:none;
        background:
          linear-gradient(100deg, rgba(7,30,18,0.94) 0%, rgba(7,30,18,0.84) 38%, rgba(7,30,18,0.52) 68%, rgba(7,30,18,0.28) 100%),
          radial-gradient(58% 70% at 90% 6%, rgba(178,138,61,0.20) 0%, rgba(178,138,61,0) 72%);
      }
      .hero::after{
        content:'';position:absolute;left:0;right:0;bottom:0;height:38%;z-index:0;pointer-events:none;
        background:linear-gradient(180deg, rgba(7,30,18,0) 0%, rgba(7,30,18,0.34) 100%);
      }
      .hero > .container{position:relative;z-index:2;width:100%}
      .hero-content{max-width:640px}
      .hero-statements{
        display:grid;gap:1.15rem;max-width:34ch;
        font-size:clamp(1.95rem, 3.9vw, 3rem);
      }
      .hero-statement{display:grid;gap:.55rem}
      .hero-statement--edba{position:relative;padding-top:1.15rem}
      .hero-statement--edba::before{
        content:'';position:absolute;top:0;left:0;width:2.75rem;height:1px;
        background:rgba(242,215,154,.85);
      }
      .hero-title{
        margin:0;max-width:22ch;
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1em;
        font-weight:600;line-height:1.08;letter-spacing:-.03em;
        color:#fff;text-shadow:0 12px 36px rgba(0,0,0,0.42), 0 1px 2px rgba(0,0,0,0.32);
      }
      .hero-title em{font-style:italic;color:#f2d79a}
      .hero-title a{display:block;color:inherit;text-decoration:none;transition:color .2s ease}
      .hero-title a:hover em,
      .hero-title a:focus-visible em{color:#fff}
      .hero-title a:focus-visible{outline:2px solid #f2d79a;outline-offset:4px;border-radius:2px}
      .hero-lead{
        margin:0;max-width:44ch;color:rgba(255,255,255,0.9);
        font-size:.98rem;line-height:1.6;
        text-shadow:0 1px 14px rgba(0,0,0,0.35);
      }
      .hero-actions .hero-btn{
        border-radius:10px;padding:.8rem 1.25rem;
        font-size:.9rem;font-weight:750;letter-spacing:.01em;
        border:1px solid transparent;line-height:1.25;
        transition:background .2s ease,border-color .2s ease,color .2s ease,transform .2s ease;
      }
      .hero-actions .hero-btn:hover{transform:translateY(-1px)}
      .hero-actions .hero-btn-primary{
        color:#0d3d22;background:#fff;border-color:#fff;
        box-shadow:0 14px 30px rgba(7,30,18,0.22);
      }
      .hero-actions .hero-btn-primary:hover{color:#0a2f1a;background:#f4f1e6;border-color:#f4f1e6}
      .hero-actions .hero-btn-secondary{
        color:#fff;background:rgba(9,26,17,0.34);border-color:rgba(255,255,255,0.56);
      }
      .hero-actions .hero-btn-secondary:hover{background:rgba(9,26,17,0.52);border-color:rgba(255,255,255,0.78)}
      /* Intro */
      .hp-intro-grid{
        display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);
        gap:clamp(1.8rem,4.5vw,3.6rem);align-items:start;
      }
      .hp-intro-copy p{color:var(--hp-soft);line-height:1.8;margin:0 0 1rem}
      .hp-intro-copy p:last-of-type{margin-bottom:1.3rem}
      .hp-pillars{display:grid;gap:.75rem}
      .hp-pillar{
        display:flex;gap:.95rem;align-items:flex-start;
        padding:1.05rem 1.1rem;border-radius:14px;
        background:#fff;border:1px solid var(--hp-line);
        transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease;
      }
      .hp-pillar:hover{transform:translateY(-3px);box-shadow:0 18px 38px rgba(20,35,27,0.08);border-color:rgba(31,143,74,.3)}
      .hp-pillar-icon{
        flex:0 0 auto;width:40px;height:40px;border-radius:11px;
        display:grid;place-items:center;
        background:rgba(31,143,74,0.1);color:var(--brand-dark);
      }
      .hp-pillar-icon svg{width:20px;height:20px}
      .hp-pillar h3{margin:0 0 .2rem;font-size:1rem;font-weight:800;color:var(--hp-ink)}
      .hp-pillar p{margin:0;font-size:.9rem;line-height:1.6;color:var(--hp-soft)}

      /* Atelier (photo optionnelle) */
      .hp-atelier{background:var(--hp-paper);padding-top:0}
      .hp-atelier-grid{
        display:grid;grid-template-columns:minmax(0,1.08fr) minmax(0,.92fr);
        gap:clamp(1.6rem,4vw,3.2rem);align-items:center;
      }
      .hp-atelier-fig{
        position:relative;margin:0;overflow:hidden;
        border-radius:20px;border:1px solid var(--hp-line);
        aspect-ratio:16/9;background:#e9e4d6;
        box-shadow:0 28px 64px rgba(20,35,27,0.12);
      }
      .hp-atelier-fig img{
        width:100%;height:100%;object-fit:cover;display:block;
        transition:transform .9s cubic-bezier(.2,.9,.2,1);
      }
      .hp-atelier-fig:hover img{transform:scale(1.035)}
      .hp-atelier-fig::after{
        content:"";position:absolute;inset:0;pointer-events:none;border-radius:inherit;
        box-shadow:inset 0 0 0 1px rgba(255,255,255,0.16);
      }
      .hp-atelier-fig figcaption{
        position:absolute;left:14px;bottom:14px;z-index:2;
        padding:.42rem .75rem;border-radius:999px;
        font-size:.72rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;
        color:#fff;background:rgba(9,26,17,0.55);
        border:1px solid rgba(255,255,255,0.28);
        backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
      }
      .hp-atelier-copy .hp-link{margin-top:1.1rem}
      @media (max-width:991.98px){
        .hp-atelier-grid{grid-template-columns:1fr;gap:1.6rem}
        .hp-atelier-fig{aspect-ratio:16/10}
      }
      @media (max-width:575.98px){
        .hp-atelier-fig{border-radius:16px}
      }
      @media (prefers-reduced-motion: reduce){
        .hp-atelier-fig img{transition:none}
        .hp-atelier-fig:hover img{transform:none}
      }

      /* Domaines */
      .hp-domains{background:#fff;border-top:1px solid var(--hp-line);border-bottom:1px solid var(--hp-line)}
      .hp-domain-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .hp-domain{
        position:relative;overflow:hidden;
        display:flex;flex-direction:column;gap:.45rem;
        padding:1.3rem 1.25rem 1.3rem;
        border-radius:16px;background:var(--hp-paper);
        border:1px solid var(--hp-line);
        text-decoration:none;color:inherit;
        transition:transform .28s cubic-bezier(.2,.8,.2,1),box-shadow .28s ease,border-color .28s ease,background .28s ease;
      }
      .hp-domain::after{
        content:"";position:absolute;left:0;top:0;bottom:0;width:3px;
        background:var(--hp-gold);transform:scaleY(0);transform-origin:top;
        transition:transform .3s ease;
      }
      .hp-domain:hover{
        transform:translateY(-4px);background:#fff;
        box-shadow:0 24px 46px rgba(20,35,27,0.1);
        border-color:rgba(31,143,74,.28);
      }
      .hp-domain:hover::after{transform:scaleY(1)}
      .hp-domain-num{font-family:"Source Serif 4",Georgia,serif;font-size:.92rem;font-weight:600;color:var(--hp-gold)}
      .hp-domain h3{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.14rem;font-weight:600;line-height:1.22;margin:0;color:var(--hp-ink);
      }
      .hp-domain p{margin:0;font-size:.92rem;line-height:1.62;color:var(--hp-soft);flex:1}
      .hp-domain-arrow{
        margin-top:.45rem;display:inline-flex;align-items:center;gap:.35rem;
        font-size:.84rem;font-weight:800;color:var(--brand-dark);
        transition:gap .2s ease;
      }
      .hp-domain:hover .hp-domain-arrow{gap:.6rem}

      /* LIME */
      .hp-lime{
        position:relative;overflow:hidden;color:#fff;
        background:linear-gradient(135deg,#0b3a20 0%,#0f5d2a 55%,#12703a 100%);
      }
      .hp-lime::before{
        content:"";position:absolute;width:520px;height:520px;border-radius:50%;
        right:-160px;top:-220px;pointer-events:none;
        background:radial-gradient(circle, rgba(242,215,154,0.22) 0%, rgba(242,215,154,0) 62%);
      }
      .hp-lime-grid{
        position:relative;display:grid;
        grid-template-columns:minmax(0,1.12fr) minmax(0,.88fr);
        gap:clamp(1.8rem,4vw,3.4rem);align-items:center;
      }
      .hp-lime .hp-kicker{color:#f2d79a}
      .hp-lime .hp-kicker::before{background:rgba(242,215,154,.75)}
      .hp-lime .hp-h2{color:#fff}
      .hp-lime .hp-lead{color:rgba(255,255,255,0.85)}
      .hp-lime-actions{margin-top:1.4rem;display:flex;gap:.7rem;flex-wrap:wrap}
      .hp-lime-actions .btn{
        border-radius:10px;padding:.76rem 1.2rem;font-weight:750;font-size:.9rem;
        transition:background .2s ease,border-color .2s ease,color .2s ease;
      }
      .hp-lime-actions .btn-light{background:#fff;color:#0d3d22;border-color:#fff}
      .hp-lime-actions .btn-light:hover{background:#f4f1e6;border-color:#f4f1e6}
      .hp-lime-actions .btn-outline-light{color:#fff;border-color:rgba(255,255,255,.6);background:rgba(255,255,255,.06)}
      .hp-lime-actions .btn-outline-light:hover{background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.8)}
      .hp-lime-panel{display:grid;gap:.65rem}
      .hp-lime-public{
        display:flex;gap:.8rem;align-items:flex-start;
        padding:.85rem .95rem;border-radius:12px;
        background:rgba(255,255,255,0.07);
        border:1px solid rgba(255,255,255,0.16);
      }
      .hp-lime-public-num{flex:0 0 auto;font-family:"Source Serif 4",Georgia,serif;font-size:.85rem;font-weight:600;line-height:1.5;color:#f2d79a}
      .hp-lime-public strong{display:block;font-size:.93rem;font-weight:800;line-height:1.35}
      .hp-lime-public span{display:block;font-size:.84rem;line-height:1.5;color:rgba(255,255,255,0.76)}

      /* Actualités */
      .hp-news-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .hp-news{
        display:flex;flex-direction:column;
        padding:1.3rem 1.25rem;border-radius:16px;
        background:#fff;border:1px solid var(--hp-line);
        text-decoration:none;color:inherit;
        transition:transform .28s cubic-bezier(.2,.8,.2,1),box-shadow .28s ease,border-color .28s ease;
      }
      .hp-news:hover{transform:translateY(-4px);box-shadow:0 24px 46px rgba(20,35,27,0.1);border-color:rgba(31,143,74,.28)}
      .hp-news-top{display:flex;align-items:center;gap:.75rem;margin-bottom:.9rem}
      .hp-news-date{
        flex:0 0 auto;width:48px;height:48px;border-radius:12px;
        display:grid;place-items:center;text-align:center;line-height:1;
        background:rgba(31,143,74,0.08);border:1px solid rgba(31,143,74,0.16);
      }
      .hp-news-day{font-family:"Source Serif 4",Georgia,serif;font-size:1.06rem;font-weight:600;color:var(--brand-dark)}
      .hp-news-month{display:block;margin-top:.2rem;font-size:.58rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--hp-soft)}
      .hp-news-cat{font-size:.68rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--hp-gold)}
      .hp-news h3{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.1rem;font-weight:600;line-height:1.28;
        margin:0 0 .45rem;color:var(--hp-ink);
      }
      .hp-news p{margin:0 0 1rem;font-size:.9rem;line-height:1.62;color:var(--hp-soft);flex:1}
      .hp-news-link{display:inline-flex;align-items:center;gap:.35rem;font-size:.84rem;font-weight:800;color:var(--brand-dark);transition:gap .2s ease}
      .hp-news:hover .hp-news-link{gap:.6rem}

      /* Aller plus loin */
      .hp-links{background:#fff;border-top:1px solid var(--hp-line)}
      .hp-links-grid{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:.85rem}
      .hp-link-card{
        display:flex;flex-direction:column;gap:.35rem;
        padding:1.15rem 1.15rem;border-radius:14px;
        border:1px solid var(--hp-line);background:var(--hp-paper);
        text-decoration:none;color:inherit;
        transition:background .25s ease,border-color .25s ease,transform .25s ease,box-shadow .25s ease;
      }
      .hp-link-card:hover{
        background:var(--brand-dark);border-color:var(--brand-dark);
        color:#fff;transform:translateY(-3px);
        box-shadow:0 20px 40px rgba(15,93,42,0.2);
      }
      .hp-link-card h3{font-size:1rem;font-weight:800;margin:0}
      .hp-link-card p{margin:0;font-size:.84rem;line-height:1.5;color:var(--hp-soft);transition:color .25s ease}
      .hp-link-card:hover p{color:rgba(255,255,255,0.8)}
      .hp-link-card span{margin-top:auto;padding-top:.6rem;font-size:.82rem;font-weight:800;color:var(--brand-dark);transition:color .25s ease}
      .hp-link-card:hover span{color:#f2d79a}

      /* Animations */
      @keyframes hpRise{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
      @keyframes hpFloat{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(-18px,16px,0)}}
      .hero-content > *{animation:hpRise .85s cubic-bezier(.2,.7,.2,1) both}
      .hero-content > :nth-child(2){animation-delay:.1s}
      .hero-content > :nth-child(3){animation-delay:.2s}
      .hero-content > :nth-child(4){animation-delay:.3s}
      .hp-lime::before{animation:hpFloat 13s ease-in-out infinite}

      @media (max-width:1199.98px){
        .hp-links-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
      }
      @media (max-width:991.98px){
        .hero{min-height:clamp(430px, 62vw, 540px);background-position:center 40%}
        .hero::before{
          background:
            linear-gradient(102deg, rgba(7,30,18,0.95) 0%, rgba(7,30,18,0.86) 46%, rgba(7,30,18,0.58) 100%),
            radial-gradient(60% 70% at 88% 4%, rgba(178,138,61,0.16) 0%, rgba(178,138,61,0) 72%);
        }
        .hero-content{max-width:none}
        .hp-intro-grid,.hp-lime-grid{grid-template-columns:1fr}
        .hp-domain-grid,.hp-news-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .hp-links-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
      }
      @media (max-width:767.98px){
        .hp-section{padding:2.6rem 0}
        .hp-head{align-items:flex-start}
        .hp-domain-grid,.hp-news-grid,.hp-links-grid{grid-template-columns:1fr}
      }
      @media (max-width:575.98px){
        .hero{
          min-height:clamp(420px, 118vw, 560px);
          padding:2.4rem 0 2.6rem;
          background-position:center 38%;
        }
        .hero::before{
          background:
            linear-gradient(100deg, rgba(7,30,18,0.92) 0%, rgba(7,30,18,0.83) 52%, rgba(7,30,18,0.68) 100%),
            linear-gradient(180deg, rgba(7,30,18,0.16) 0%, rgba(7,30,18,0) 38%);
        }
        .hero-statements{gap:1rem;font-size:clamp(1.85rem, 8vw, 2.4rem)}
        .hero-statement{gap:.45rem}
        .hero-lead{font-size:.96rem;line-height:1.55}
        .hero-actions{margin-top:1.15rem!important}
        .hero-actions .hero-btn{flex:1 1 100%;justify-content:center}
      }
      @media (prefers-reduced-motion: reduce){
        html{scroll-behavior:auto}
        .hero-content > *,.hp-lime::before{animation:none!important}
        .hp-domain,.hp-news,.hp-pillar,.hp-link-card{transition:none!important}
      }

      /* small horizontal padding for full-width containers so content doesn't touch screen edges */
      .container-fluid{padding-left:.75rem;padding-right:.75rem}
      .training-card{transition:transform .4s ease,opacity .4s ease;opacity:0;transform:translateY(12px)}
      .training-card.visible{opacity:1;transform:none}
      .training-image{height:180px;object-fit:cover;width:100%;border-radius:.25rem}
      .btn-primary{background:var(--brand-dark);border-color:var(--brand-dark)}

      /* About page — editorial */
      .about-page{
        --about-ink:#12211a;
        --about-soft:#4c6054;
        --about-paper:#fbf9f3;
        --about-line:rgba(18,33,26,0.12);
        --about-gold:#b28a3d;
        background:
          radial-gradient(1100px 420px at 10% -6%, rgba(31,143,74,0.07), transparent 60%),
          var(--about-paper);
        color:var(--about-ink);
      }
      .about-page .container{max-width:1140px}
      .about-page [id]{scroll-margin-top:104px}
      .about-section{padding:clamp(2.6rem,5.2vw,4.4rem) 0}
      .about-kicker{
        display:inline-flex;align-items:center;gap:.55rem;
        font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;
        color:var(--brand-dark);
      }
      .about-kicker::before{content:"";width:26px;height:1px;background:var(--about-gold)}
      .about-h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.7rem,3vw,2.45rem);
        line-height:1.14;letter-spacing:-.02em;font-weight:600;
        margin:.6rem 0 .9rem;color:var(--about-ink);
      }
      .about-lead{max-width:66ch;color:var(--about-soft);line-height:1.75;font-size:1.02rem}
      .about-section-head{max-width:66ch;margin-bottom:clamp(1.6rem,3vw,2.5rem)}

      /* Hero */
      .about-hero{
        position:relative;overflow:hidden;isolation:isolate;
        padding:clamp(3rem,6vw,5.2rem) 0 clamp(2.6rem,5vw,4rem);
        background:
          radial-gradient(900px 380px at 88% 4%, rgba(200,162,74,0.22), transparent 62%),
          linear-gradient(135deg,#0b3a20 0%,#0f5d2a 58%,#12703a 100%);
        color:#fff;
      }
      .about-hero::after{
        content:"";position:absolute;inset:0;z-index:-1;pointer-events:none;
        background-image:linear-gradient(90deg, rgba(255,255,255,0.055) 1px, transparent 1px);
        background-size:88px 100%;
        -webkit-mask-image:linear-gradient(180deg, rgba(0,0,0,.9), transparent 92%);
        mask-image:linear-gradient(180deg, rgba(0,0,0,.9), transparent 92%);
      }
      .about-hero-grid{
        display:grid;grid-template-columns:minmax(0,1.55fr) minmax(0,1fr);
        gap:clamp(1.6rem,4vw,3.4rem);align-items:end;
      }
      .about-hero-eyebrow{
        display:inline-flex;align-items:center;gap:.65rem;
        font-size:.72rem;font-weight:800;letter-spacing:.22em;text-transform:uppercase;
        color:#f2d79a;
      }
      .about-hero-eyebrow::before{content:"";width:34px;height:1px;background:rgba(242,215,154,.8)}
      .about-hero h1{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(2.15rem,5.2vw,3.9rem);
        line-height:1.03;letter-spacing:-.03em;font-weight:600;
        margin:1rem 0 1.1rem;color:#fff;
      }
      .about-hero h1 em{font-style:italic;color:#f2d79a}
      .about-hero-lead{
        max-width:52ch;margin:0 0 1.6rem;
        color:rgba(255,255,255,.87);line-height:1.7;
        font-size:clamp(1rem,1.2vw,1.1rem);
      }
      .about-hero-actions{display:flex;flex-wrap:wrap;gap:.7rem}
      .about-hero-actions .btn{border-radius:10px;padding:.76rem 1.2rem;font-weight:750;font-size:.9rem}
      .about-hero-actions .btn-light{background:#fff;color:#0d3d22;border-color:#fff}
      .about-hero-actions .btn-light:hover{background:#f4f1e6;border-color:#f4f1e6;color:#0a2f1a}
      .about-hero-actions .btn-outline-light{color:#fff;border-color:rgba(255,255,255,.55);background:rgba(255,255,255,.06)}
      .about-hero-actions .btn-outline-light:hover{background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.8)}

      .about-hero-panel{
        border-radius:18px;padding:1.25rem 1.35rem;
        background:rgba(255,255,255,.07);
        border:1px solid rgba(255,255,255,.16);
        backdrop-filter:blur(10px);-webkit-backdrop-filter:blur(10px);
      }
      .about-hero-panel-title{
        font-size:.68rem;letter-spacing:.18em;text-transform:uppercase;
        font-weight:800;color:#f2d79a;margin:0 0 .9rem;
      }
      .about-hero-facts{list-style:none;margin:0;padding:0;display:grid;gap:.8rem}
      .about-hero-fact{display:flex;gap:.75rem;align-items:flex-start}
      .about-hero-fact-num{
        flex:0 0 auto;min-width:1.5rem;
        font-family:"Source Serif 4",Georgia,serif;font-size:.95rem;line-height:1.4;
        color:#f2d79a;font-weight:600;
      }
      .about-hero-fact strong{display:block;font-size:.92rem;font-weight:800;color:#fff;line-height:1.35}
      .about-hero-fact span{display:block;font-size:.86rem;line-height:1.5;color:rgba(255,255,255,.78)}

      /* Anchor summary */
      .about-anchors{position:relative;z-index:3;margin-top:-1.5rem}
      .about-anchors-inner{
        display:flex;flex-wrap:wrap;gap:.3rem;justify-content:center;
        padding:.5rem .7rem;border-radius:999px;
        background:#fff;border:1px solid var(--about-line);
        box-shadow:0 18px 40px rgba(18,33,26,.10);
      }
      .about-anchor{
        display:inline-flex;align-items:center;
        padding:.44rem .82rem;border-radius:999px;
        font-size:.82rem;font-weight:700;color:#3d5145;text-decoration:none;
        transition:background .18s ease,color .18s ease;
      }
      .about-anchor:hover,.about-anchor:focus-visible{background:rgba(31,143,74,.10);color:var(--brand-dark)}

      /* Intro */
      .about-intro-grid{
        display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.5fr);
        gap:clamp(1.6rem,4vw,3.5rem);align-items:start;
      }
      .about-intro-aside{padding-left:1.15rem;border-left:2px solid var(--about-gold)}
      .about-quote{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.22rem,2vw,1.58rem);line-height:1.36;
        font-weight:500;color:var(--about-ink);margin:.7rem 0 0;
      }
      .about-quote em{color:var(--brand-dark)}
      .about-prose p{color:#42564a;line-height:1.82;margin:0 0 1rem;font-size:1rem}
      .about-prose p:last-child{margin-bottom:0}
      .about-prose strong{color:var(--about-ink);font-weight:750}

      /* Domaines */
      .about-domains{
        background:#fff;
        border-top:1px solid var(--about-line);
        border-bottom:1px solid var(--about-line);
      }
      .about-domain-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .about-domain{
        position:relative;overflow:hidden;
        padding:1.35rem 1.3rem 1.4rem;
        border-radius:16px;
        background:var(--about-paper);
        border:1px solid var(--about-line);
        transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease;
      }
      .about-domain:hover{transform:translateY(-3px);box-shadow:0 22px 44px rgba(18,33,26,.10);border-color:rgba(31,143,74,.3)}
      .about-domain-num{
        display:inline-block;margin-bottom:.9rem;padding-bottom:.35rem;
        font-family:"Source Serif 4",Georgia,serif;font-size:1.05rem;font-weight:600;
        color:var(--about-gold);border-bottom:1px solid rgba(178,138,61,.35);
      }
      .about-domain h3{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.18rem;line-height:1.22;font-weight:600;
        margin:0 0 .5rem;color:var(--about-ink);
      }
      .about-domain p{margin:0;color:#4f6357;line-height:1.68;font-size:.94rem}

      /* Mission / Vision */
      .about-mv-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.1rem}
      .about-mv{
        padding:clamp(1.6rem,3vw,2.3rem);border-radius:18px;
        background:#fff;border:1px solid var(--about-line);
        box-shadow:0 16px 40px rgba(18,33,26,.05);
      }
      .about-mv--dark{
        background:linear-gradient(145deg,#0e4326,#12703a);
        border-color:transparent;color:#fff;
        box-shadow:0 22px 50px rgba(15,93,42,.18);
      }
      .about-mv h3{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.4rem;font-weight:600;line-height:1.2;margin:.55rem 0 .85rem;
      }
      .about-mv p{margin:0 0 .8rem;color:#4c6054;line-height:1.75}
      .about-mv p:last-child{margin-bottom:0}
      .about-mv--dark p{color:rgba(255,255,255,.85)}
      .about-mv--dark .about-kicker{color:#f2d79a}
      .about-mv--dark .about-kicker::before{background:rgba(242,215,154,.7)}

      /* Valeurs */
      .about-values{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .about-value{
        display:flex;gap:.9rem;align-items:flex-start;
        padding:1.2rem 1.15rem;border-radius:14px;
        background:#fff;border:1px solid var(--about-line);
      }
      .about-value-mark{
        flex:0 0 auto;width:34px;height:34px;border-radius:50%;
        display:grid;place-items:center;
        background:rgba(31,143,74,.1);color:var(--brand-dark);
        font-family:"Source Serif 4",Georgia,serif;font-weight:600;font-size:.95rem;
      }
      .about-value h3{font-size:.98rem;font-weight:800;letter-spacing:-.01em;margin:0 0 .3rem;color:var(--about-ink)}
      .about-value p{margin:0;color:#53675b;line-height:1.6;font-size:.9rem}

      /* Mot du PDG */
      .about-leader{
        display:grid;grid-template-columns:minmax(0,.85fr) minmax(0,1.4fr);
        gap:clamp(1.6rem,4vw,3.2rem);align-items:start;
      }
      .about-leader-card{
        position:sticky;top:100px;
        border-radius:20px;overflow:hidden;
        background:linear-gradient(160deg,#fffdf7,#f6f1e3);
        border:1px solid rgba(178,138,61,.28);
        box-shadow:0 20px 48px rgba(18,33,26,.07);
      }
      .about-leader-photo{
        position:relative;margin:0;aspect-ratio:4 / 3;overflow:hidden;
        background:#0f4425;
      }
      .about-leader-photo picture{display:block;width:100%;height:100%}
      .about-leader-photo img{
        width:100%;height:100%;display:block;
        object-fit:cover;object-position:center 35%;
      }
      .about-leader-photo::after{
        content:"";position:absolute;inset:0;pointer-events:none;
        background:linear-gradient(180deg,transparent 58%,rgba(12,32,20,.34));
      }
      .about-leader-badge{
        position:absolute;left:1rem;bottom:1rem;z-index:1;
        width:46px;height:46px;border-radius:50%;
        display:grid;place-items:center;
        background:rgba(12,54,30,.72);
        border:1px solid rgba(242,215,154,.55);
        color:#f2d79a;
        font-family:"Source Serif 4",Georgia,serif;font-size:1rem;font-weight:600;
        backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px);
      }
      .about-leader-caption{padding:1.15rem 1.3rem 1.35rem}
      .about-leader-name{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.22rem;font-weight:600;line-height:1.25;
        margin:0 0 .3rem;color:var(--about-ink);
      }
      .about-leader-role{
        font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;
        color:var(--about-gold);margin:0;
      }
      .about-leader-bio .about-h2{margin-top:.6rem}
      .about-leader-name{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.22rem;font-weight:600;line-height:1.25;
        margin:0 0 .3rem;color:var(--about-ink);
      }
      .about-leader-role{
        font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;
        color:var(--about-gold);margin:0;
      }
      .about-leader-bio p{color:#42564a;line-height:1.82;margin:0 0 1rem}
      .about-leader-bio p:last-child{margin-bottom:0}
      .about-leader-bio strong{color:var(--about-ink);font-weight:750}
      .about-pullquote{
        margin:1.4rem 0 0;padding:1.1rem 0 0;
        border-top:1px solid rgba(178,138,61,.3);
        font-family:"Source Serif 4",Georgia,serif;font-style:italic;
        font-size:1.06rem;line-height:1.52;color:var(--brand-dark);
      }

      /* Final CTA */
      .about-cta{
        position:relative;overflow:hidden;
        border-radius:22px;padding:clamp(2rem,4.5vw,3.2rem);
        background:
          radial-gradient(700px 320px at 85% 0%, rgba(200,162,74,0.24), transparent 62%),
          linear-gradient(135deg,#0b3a20,#12703a);
        color:#fff;text-align:center;
      }
      .about-cta h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.6rem,3.2vw,2.4rem);font-weight:600;line-height:1.15;
        letter-spacing:-.02em;margin:0 0 .8rem;
      }
      .about-cta p{max-width:60ch;margin:0 auto 1.6rem;color:rgba(255,255,255,.85);line-height:1.7}
      .about-cta-actions{display:flex;flex-wrap:wrap;gap:.7rem;justify-content:center}
      .about-cta-actions .btn{border-radius:10px;padding:.78rem 1.3rem;font-weight:750;font-size:.92rem}
      .about-cta-actions .btn-light{background:#fff;color:#0d3d22;border-color:#fff}
      .about-cta-actions .btn-outline-light{color:#fff;border-color:rgba(255,255,255,.6);background:rgba(255,255,255,.06)}
      .about-cta-signature{
        max-width:62ch;margin:1.8rem auto 0;padding-top:1.2rem;
        border-top:1px solid rgba(255,255,255,.18);
        font-family:"Source Serif 4",Georgia,serif;font-style:italic;
        font-size:.98rem;line-height:1.6;color:#f2d79a;
      }

      @media (max-width:991.98px){
        .about-hero-grid,.about-intro-grid,.about-leader{grid-template-columns:1fr}
        .about-leader-card{position:static}
        .about-hero-panel{max-width:520px}
        .about-domain-grid,.about-values{grid-template-columns:repeat(2,minmax(0,1fr))}
      }
      @media (max-width:767.98px){
        .about-domain-grid,.about-values,.about-mv-grid{grid-template-columns:1fr}
        .about-anchors{margin-top:-1rem}
        .about-anchors-inner{border-radius:18px;justify-content:flex-start}
        .about-hero-actions .btn,.about-cta-actions .btn{flex:1 1 auto}
        .about-page [id]{scroll-margin-top:88px}
      }
      @media (max-width:575.98px){
        .about-hero{padding-top:2.4rem;padding-bottom:2.6rem}
        .about-hero-panel{display:none}
        .about-hero h1{margin-bottom:.9rem}
      }

      /* Contact page */
      .contact-page{background:#fbf9f3;color:#14231b}
      .contact-page [id]{scroll-margin-top:100px}
      .contact-hero{padding-top:clamp(2.2rem,4vw,3.4rem);padding-bottom:clamp(2.4rem,4.4vw,3.6rem)}
      .contact-hero .about-hero-lead{max-width:56ch}
      .contact-main{padding:clamp(2.2rem,4.4vw,3.6rem) 0 clamp(2.4rem,4.6vw,3.8rem)}
      .contact-kicker{
        display:inline-block;font-size:.7rem;font-weight:850;letter-spacing:.16em;
        text-transform:uppercase;color:var(--brand-dark);
      }
      .contact-grid{
        display:grid;grid-template-columns:minmax(0,.82fr) minmax(0,1.18fr);
        gap:clamp(1.4rem,3vw,2.6rem);align-items:start;
      }

      .contact-aside{
        padding:clamp(1.2rem,2.2vw,1.6rem);
        border-radius:18px;background:#fff;
        border:1px solid rgba(31,143,74,0.16);
        box-shadow:0 18px 42px rgba(11,17,24,0.07);
      }
      .contact-aside-title{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.3rem,2vw,1.6rem);font-weight:600;line-height:1.18;letter-spacing:-.02em;
        color:var(--brand-dark);margin:.55rem 0 1.15rem;
      }
      .contact-steps{list-style:none;margin:0;padding:0;display:grid;gap:1rem}
      .contact-steps li{display:flex;gap:.8rem;align-items:flex-start}
      .contact-step-num{
        flex:0 0 auto;width:28px;height:28px;border-radius:50%;
        display:grid;place-items:center;
        background:rgba(31,143,74,0.12);color:var(--brand-dark);
        font-weight:900;font-size:.82rem;line-height:1;
      }
      .contact-steps strong{display:block;font-size:.94rem;font-weight:800;color:#1d3326;line-height:1.3}
      .contact-steps p{margin:.18rem 0 0;font-size:.88rem;line-height:1.55;color:#5d7264}
      .contact-aside-meta{
        margin-top:1.25rem;padding-top:1.1rem;
        border-top:1px solid rgba(31,143,74,0.14);
        display:grid;gap:.7rem;
      }
      .contact-aside-meta div{display:flex;justify-content:space-between;gap:1rem;align-items:baseline}
      .contact-aside-meta span{font-size:.74rem;text-transform:uppercase;letter-spacing:.08em;color:#56695c;font-weight:800}
      .contact-aside-meta strong{font-size:.9rem;color:var(--brand-dark);text-align:right}
      .contact-aside-meta a{color:inherit;text-decoration:none;border-bottom:1px solid rgba(31,143,74,0.32)}
      .contact-aside-meta a:hover{color:var(--brand-green);border-color:var(--brand-green)}
      .contact-quick-links{margin-top:1.15rem;display:grid;gap:.45rem}
      .contact-quick-link{
        display:flex;align-items:center;justify-content:space-between;gap:.6rem;
        padding:.6rem .8rem;border-radius:10px;
        border:1px solid rgba(31,143,74,0.18);
        color:var(--brand-dark);font-weight:750;text-decoration:none;font-size:.9rem;
        transition:background .2s ease,border-color .2s ease,transform .2s ease;
      }
      .contact-quick-link:hover{background:rgba(31,143,74,0.06);border-color:rgba(31,143,74,0.34);transform:translateX(2px)}
      .contact-quick-link svg{width:16px;height:16px;flex:0 0 auto}

      .contact-form-card{
        padding:clamp(1.2rem,2.6vw,2rem);
        border-radius:20px;background:#fff;
        border:1px solid rgba(31,143,74,0.16);
        box-shadow:0 24px 60px rgba(11,17,24,0.09);
      }
      .contact-form-head h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.4rem,2.2vw,1.8rem);font-weight:600;line-height:1.16;letter-spacing:-.02em;
        color:var(--brand-dark);margin:.45rem 0 .35rem;
      }
      .contact-form-head p{margin:0 0 1.2rem;color:#56695c;font-size:.86rem}
      .contact-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
      .contact-field{min-width:0}
      .contact-field--full{grid-column:1 / -1}
      .contact-field label{display:block;font-size:.86rem;font-weight:750;color:#22392c;margin-bottom:.35rem}
      .contact-field .req{color:#b3402e}
      .contact-optional{font-weight:600;color:#56695c;font-size:.78rem}
      .contact-form-grid .form-control,
      .contact-form-grid .form-select{
        min-height:46px;border-radius:11px;
        border:1px solid rgba(31,143,74,0.22);
        background:#fcfdfc;color:#1d2c23;font-size:.92rem;
        padding:.6rem .8rem;
        transition:border-color .2s ease,box-shadow .2s ease,background .2s ease;
      }
      .contact-form-grid .form-control:focus,
      .contact-form-grid .form-select:focus{
        border-color:rgba(31,143,74,0.5);
        box-shadow:0 0 0 .2rem rgba(31,143,74,0.14);
        background:#fff;
      }
      .contact-form-grid textarea.form-control{min-height:170px;line-height:1.6}
      .contact-form-grid .is-invalid{border-color:#c0392b}
      .contact-hint{margin-top:.35rem;font-size:.78rem;color:#56695c}
      .contact-submit-row{
        grid-column:1 / -1;margin-top:.35rem;
        display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;
      }
      .contact-consent{flex:1 1 260px;margin:0;font-size:.8rem;line-height:1.5;color:#56695c}
      .contact-submit-btn{
        display:inline-flex;align-items:center;gap:.5rem;
        border-radius:11px;padding:.78rem 1.3rem;
        font-weight:800;font-size:.9rem;
        background:var(--brand-dark);border:1px solid var(--brand-dark);color:#fff;
        box-shadow:0 14px 30px rgba(11,58,32,0.18);
        transition:background .2s ease,transform .2s ease,box-shadow .2s ease;
      }
      .contact-submit-btn:hover{background:#0b4c24;border-color:#0b4c24;color:#fff;transform:translateY(-1px);box-shadow:0 18px 34px rgba(11,58,32,0.22)}
      .contact-submit-btn svg{width:16px;height:16px}

      .contact-flash{
        display:flex;gap:.75rem;align-items:flex-start;
        border-radius:14px;padding:.9rem 1rem;margin-bottom:1.4rem;
        border:1px solid transparent;
      }
      .contact-flash svg{width:20px;height:20px;flex:0 0 auto;margin-top:.1rem}
      .contact-flash strong{display:block;font-weight:850;margin-bottom:.12rem}
      .contact-flash span{display:block;font-size:.9rem;line-height:1.5}
      .contact-flash--ok{background:#eefaf0;border-color:rgba(31,143,74,0.3);color:#14532d}
      .contact-flash--error{background:#fdf1ef;border-color:rgba(180,50,35,0.24);color:#7a2318}

      .contact-faq-section{padding:0 0 clamp(2.6rem,5vw,4rem)}
      .contact-faq-head{max-width:620px;margin-bottom:1.4rem}
      .contact-faq-head h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.5rem,2.6vw,2.1rem);font-weight:600;line-height:1.14;letter-spacing:-.02em;
        color:var(--brand-dark);margin:.45rem 0 0;
      }
      .contact-faq-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .contact-faq{
        padding:1.15rem 1.2rem;border-radius:16px;background:#fff;
        border:1px solid rgba(31,143,74,0.14);
        box-shadow:0 12px 30px rgba(11,17,24,0.05);
        display:flex;flex-direction:column;
      }
      .contact-faq h3{font-size:1rem;font-weight:800;color:#1d3326;line-height:1.35;margin:0 0 .45rem}
      .contact-faq p{margin:0 0 .75rem;font-size:.88rem;line-height:1.6;color:#5d7264;flex:1 1 auto}
      .contact-faq a{
        font-size:.84rem;font-weight:800;color:var(--brand-dark);
        text-decoration:none;border-bottom:1px solid rgba(31,143,74,0.32);
        padding-bottom:1px;align-self:flex-start;
      }
      .contact-faq a:hover{color:var(--brand-green);border-color:var(--brand-green)}

      @media (max-width:991.98px){
        .contact-grid{grid-template-columns:1fr}
        .contact-form-card{order:1}
        .contact-aside{order:2}
        .contact-faq-grid{grid-template-columns:1fr}
      }
      @media (max-width:575.98px){
        .contact-page [id]{scroll-margin-top:84px}
        .contact-form-grid{grid-template-columns:1fr}
        .contact-form-card{border-radius:16px}
        .contact-submit-row{flex-direction:column;align-items:stretch}
        .contact-submit-btn{justify-content:center;width:100%}
        .contact-aside-meta div{flex-direction:column;gap:.12rem;align-items:flex-start}
        .contact-aside-meta strong{text-align:left}
      }


      /* Trainings pages */
      .page-hero--trainings h1,
      .page-hero--training h1,
      .page-hero--partners h1{color:var(--brand-dark);font-weight:900;letter-spacing:-0.02em}
      .page-hero--trainings p,
      .page-hero--training p,
      .page-hero--partners p{line-height:1.7}

      /* Trainings tabs (Entrepreneuriat / EDBA) */
      .trainings-tabs{position:relative;display:inline-flex;gap:.35rem;flex-wrap:wrap;
        padding:.35rem;
        border-radius:999px;
        background:rgba(31,143,74,0.06);
        border:1px solid rgba(31,143,74,0.16);
        isolation:isolate;
      }
      /* Pastille glissante : le fond dégradé ne peut pas être animé, on le déplace. */
      .trainings-tabs-glider{
        position:absolute;top:0;bottom:auto;left:0;width:0;height:0;z-index:0;
        border-radius:999px;
        background:linear-gradient(90deg,var(--brand-green),var(--brand-dark));
        opacity:0;pointer-events:none;
        transition:transform .42s cubic-bezier(.2,.9,.2,1), width .42s cubic-bezier(.2,.9,.2,1), opacity .2s ease;
      }
      .trainings-tabs.has-glider .trainings-tabs-glider{opacity:1}
      .trainings-tabs.has-glider .trainings-tab.is-active{
        background:none;border-color:transparent;box-shadow:none;color:#fff;
      }
      .trainings-tabs.has-glider .trainings-tab.is-active:hover{
        transform:none;box-shadow:none;background:none;
      }
      .trainings-tab{position:relative;z-index:1;
        display:inline-flex;align-items:center;justify-content:center;
        padding:.52rem .92rem;
        border-radius:999px;
        font-weight:900;
        letter-spacing:-0.01em;
        text-decoration:none;
        color:var(--brand-dark);
        border:1px solid transparent;
        transition:background .22s ease, border-color .22s ease, color .22s ease;
      }
      .trainings-tab:hover{
        border-color:rgba(31,143,74,0.22);
        background:rgba(31,143,74,0.06);
      }
      .trainings-tab:focus-visible{
        outline:3px solid #f5c542;
        outline-offset:2px;
      }

      .trainings-tab.is-active{color:#fff;
        background:linear-gradient(90deg,var(--brand-green),var(--brand-dark));
        border-color:rgba(255,255,255,0.18);
        box-shadow:none;
      }
      .trainings-tab.is-active:hover{
        border-color:rgba(255,255,255,0.28);
      }
      .trainings-tab-long{display:inline}
      .trainings-tab-short{display:none}
      @media (max-width:767.98px){
        .trainings-tabs{flex-wrap:nowrap;max-width:100%}
        .trainings-tab{padding:.62rem .85rem;font-size:.86rem;white-space:nowrap}
        .trainings-tab-long{display:none}
        .trainings-tab-short{display:inline}
      }

      /* Trainings panels — bascule animée entre Entrepreneuriat et EDBA */
      .trainings-panels{position:relative}
      .trainings-panel{display:none}
      .trainings-panel.is-active{display:block}
      .trainings-panel[hidden]{display:none !important}
      [data-tab-copy].is-refreshing{animation:trainingCopyIn .3s cubic-bezier(.2,.9,.2,1) backwards}
      @keyframes trainingCopyIn{
        from{opacity:.2;transform:translateY(5px)}
        to{opacity:1;transform:none}
      }
      .trainings-panel.is-active .training-catalog-card{
        animation:trainingTabIn .5s cubic-bezier(.2,.9,.2,1) backwards;
        animation-delay:calc(var(--i, 0) * 55ms);
      }
      .trainings-panel.is-active .lime-ov{animation:trainingTabIn .55s cubic-bezier(.2,.9,.2,1) backwards}
      @keyframes trainingTabIn{
        from{opacity:0;transform:translateY(14px)}
        to{opacity:1;transform:none}
      }

      /* LIME / EQD overview (Programmes tab) */
      .lime-ov{position:relative;overflow:hidden;
        border-radius:22px;
        background:
          radial-gradient(60% 90% at 92% 0%, rgba(178,138,61,0.10) 0%, rgba(178,138,61,0) 62%),
          #fff;
        border:1px solid rgba(20,35,27,0.10);
        box-shadow:0 26px 60px rgba(11,17,24,0.06);
        padding:clamp(1.3rem,2.6vw,2.1rem);
      }
      .lime-ov-kicker{display:inline-flex;align-items:center;gap:.55rem;
        font-size:.72rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;
        color:var(--brand-dark);
      }
      .lime-ov-kicker::before{content:"";width:26px;height:1px;background:#b28a3d}
      .lime-ov-title{font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.5rem,2.6vw,2.05rem);line-height:1.16;letter-spacing:-.02em;
        font-weight:600;color:#14231b;margin:.6rem 0 .55rem;
      }
      .lime-ov-lead{margin:0;max-width:70ch;color:#4b5f53;line-height:1.72;font-size:.96rem}
      .lime-ov-axes{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem;margin-top:1.4rem}
      .lime-ov-axis{padding:1.15rem 1.15rem;border-radius:16px;
        background:#fbf9f3;border:1px solid rgba(20,35,27,0.10);
      }
      .lime-ov-axis--dark{color:#fff;border-color:transparent;
        background:linear-gradient(135deg,#0b3a20 0%,#0f5d2a 58%,#12703a 100%);
      }
      .lime-ov-axis-num{font-family:"Source Serif 4",Georgia,serif;font-size:.82rem;font-weight:600;
        letter-spacing:.12em;text-transform:uppercase;color:#b28a3d;
      }
      .lime-ov-axis h3{font-size:1.02rem;font-weight:800;line-height:1.35;margin:.35rem 0 .7rem;color:inherit}
      .lime-ov-list{list-style:none;margin:0;padding:0;display:grid;gap:.42rem}
      .lime-ov-list li{position:relative;padding-left:1.15rem;font-size:.88rem;line-height:1.55;color:#4b5f53}
      .lime-ov-list li::before{content:"";position:absolute;left:0;top:.52em;
        width:6px;height:6px;border-radius:50%;background:rgba(31,143,74,0.55)}
      .lime-ov-axis--dark .lime-ov-list li{color:rgba(255,255,255,0.86)}
      .lime-ov-axis--dark .lime-ov-list li::before{background:#f2d79a}
      .lime-ov-sub{margin-top:1.4rem;font-size:.68rem;font-weight:800;letter-spacing:.16em;
        text-transform:uppercase;color:#7b8a80;
      }
      .lime-ov-publics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.7rem;margin-top:.7rem}
      .lime-ov-public{padding:.85rem .9rem;border-radius:13px;background:#fbf9f3;
        border:1px solid rgba(20,35,27,0.10);
        transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease;
      }
      .lime-ov-public:hover{transform:translateY(-3px);border-color:rgba(31,143,74,0.28);
        box-shadow:0 18px 34px rgba(20,35,27,0.09);
      }
      .lime-ov-public strong{display:block;font-size:.88rem;font-weight:800;line-height:1.35;color:#14231b}
      .lime-ov-public span{display:block;margin-top:.18rem;font-size:.8rem;line-height:1.5;color:#4b5f53}
      .lime-ov-methods{display:flex;flex-wrap:wrap;gap:.45rem;margin-top:1.1rem}
      .lime-ov-chip{display:inline-flex;align-items:center;gap:.35rem;
        padding:.36rem .72rem;border-radius:999px;
        font-size:.76rem;font-weight:750;color:var(--brand-dark);
        background:rgba(31,143,74,0.07);border:1px solid rgba(31,143,74,0.18);
      }
      .lime-ov-chip::before{content:"";width:5px;height:5px;border-radius:50%;background:#b28a3d}
      @media (max-width:991.98px){
        .lime-ov-axes{grid-template-columns:1fr}
        .lime-ov-publics{grid-template-columns:repeat(2,minmax(0,1fr))}
      }
      @media (max-width:575.98px){
        .lime-ov-publics{grid-template-columns:1fr}
      }
      @media (prefers-reduced-motion: reduce){
        .lime-ov-public{transition:none}
      }

      /* Training hero — background media (video/image) + readable overlay */
      .training-hero{
        position:relative;isolation:isolate;overflow:hidden;
        padding:0;color:#fff;
        background-image:var(--training-hero-image, none);
        background-size:cover;
        background-position:center 18%;
      }
      .training-hero::before{
        content:'';position:absolute;inset:0;z-index:1;pointer-events:none;
        background:
          radial-gradient(closest-side at 18% 22%, rgba(31,143,74,0.18), transparent 66%),
          radial-gradient(closest-side at 82% 18%, rgba(31,143,74,0.12), transparent 62%),
          linear-gradient(180deg, rgba(11,17,24,0.72), rgba(11,17,24,0.52));
      }
      .training-hero-bg{position:absolute;inset:0;z-index:0;pointer-events:none;overflow:hidden}
      .training-hero-bg-video{position:absolute;inset:0;width:100%;height:100%;
        object-fit:cover;object-position:center 18%;
        opacity:0;
        transform:scale(1.02);
        transition:opacity .85s cubic-bezier(.2,.9,.2,1)
      }
      .training-hero-bg-video.is-active{opacity:1}
      .training-hero--clickable{cursor:pointer}
      .training-hero > .container{position:relative;z-index:2;padding-top:5.2rem;padding-bottom:5.2rem}
      .training-hero h1{color:#fff;font-weight:900;letter-spacing:-0.02em;
        text-shadow:0 22px 60px rgba(0,0,0,0.38)
      }
      .training-hero p{color:rgba(255,255,255,0.90);
        text-shadow:0 18px 46px rgba(0,0,0,0.28)
      }
      .training-hero .section-badge{background:rgba(255,255,255,0.12);
        border:1px solid rgba(255,255,255,0.18);
        color:#fff;margin-bottom:0;font-weight:800
      }
      .training-hero-back{display:inline-flex;align-items:center;gap:.5rem;
        position:absolute;top:1rem;z-index:2;
        color:rgba(255,255,255,0.92);
        font-weight:850;
        padding:.38rem .65rem;border-radius:999px;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.14);
        transition:background .22s ease, border-color .22s ease, color .22s ease, box-shadow .22s ease
      }
      .training-hero-back:hover{color:#fff;background:rgba(255,255,255,0.12);
        border-color:rgba(255,255,255,0.18);
        box-shadow:0 16px 44px rgba(11,17,24,0.20)
      }
      .training-hero-back:focus-visible{outline:none;background:rgba(255,255,255,0.12);
        border-color:rgba(255,255,255,0.18);
        box-shadow:0 0 0 .22rem rgba(31,143,74,0.28), 0 16px 44px rgba(11,17,24,0.18)
      }
      .training-hero-back--icon{
        width:34px;
        height:34px;
        justify-content:center;
        padding:0;
        border-radius:10px;
      }
      .training-hero-back--icon svg{display:block}
      .training-hero-cta .btn{border-radius:12px;font-weight:900;
        padding:.56rem .92rem;
        font-size:1.02rem;
        line-height:1.15
      }
      @media (min-width:992px){
        .training-hero-cta{position:absolute;right:0;bottom:1.05rem}
      }
      @media (max-width:991px){
        .training-hero > .container{padding-top:4.6rem;padding-bottom:4.6rem}
        .training-hero-back{top:.85rem}
        .training-hero-cta .btn{width:100%}
      }

      .trainings-catalog-hero .trainings-catalog-head{
        display:flex;
        align-items:flex-end;
        justify-content:space-between;
        gap:1rem;
        flex-wrap:wrap;
      }
      .trainings-catalog-hero .trainings-catalog-head > *{min-width:0}
      .trainings-catalog-hero .catalog-search{margin-left:0}
      .trainings-catalog-hero .catalog-search[hidden]{display:none!important}
      .trainings-catalog-hero .trainings-catalog-sub{max-width:76ch;line-height:1.65}
      .trainings-catalog-title{
        line-height:1.14;
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-weight:600;
        letter-spacing:-0.02em;
      }
      .trainings-catalog-stat{
        min-width:100px;
        border-radius:12px;
        padding:.5rem .65rem;
        background:#fff;
        border:1px solid rgba(31,143,74,0.16);
        box-shadow:0 14px 34px rgba(11,17,24,0.06);
      }
      .trainings-catalog-stat strong{
        display:block;
        font-size:1.15rem;
        font-weight:900;
        color:var(--brand-dark);
        line-height:1.05;
      }
      .trainings-catalog-stat span{display:block;margin-top:.18rem;font-size:.78rem;color:#5f7365}

      @media (max-width:767.98px){
        .trainings-catalog-hero{padding-top:.8rem !important;padding-bottom:.7rem !important}
        .trainings-catalog-title{
          font-size:1.3rem;
          letter-spacing:-0.01em;
          white-space:normal;
          overflow-wrap:break-word;
        }
        .trainings-catalog-hero .trainings-catalog-sub{line-height:1.5}
      }

      .training-catalog-card{
        display:block;
        height:100%;
        border-radius:18px;
        overflow:hidden;
        background:#fff;
        border:1px solid rgba(31,143,74,0.2);
        box-shadow:0 18px 48px rgba(11,17,24,0.08);
        text-decoration:none;
        transition:transform .32s ease, box-shadow .32s ease, border-color .22s ease;
      }
      .training-catalog-card:hover{
        transform:translateY(-7px);
        border-color:rgba(31,143,74,0.34);
        box-shadow:0 28px 64px rgba(11,17,24,0.12);
      }
      .training-catalog-card:focus-visible{
        outline:none;
        box-shadow:0 0 0 .2rem rgba(31,143,74,0.22), 0 24px 58px rgba(11,17,24,0.1);
      }
      .training-catalog-media{
        position:relative;
        aspect-ratio:16/10;
        overflow:hidden;
        background:linear-gradient(180deg,rgba(31,143,74,0.06),rgba(31,143,74,0.14));
      }
      .training-catalog-media img{
        width:100%;
        height:100%;
        object-fit:cover;
        display:block;
        transition:transform .65s ease;
      }
      .training-catalog-card:hover .training-catalog-media img{transform:scale(1.05)}
      .training-catalog-placeholder{width:100%;height:100%}
      .training-catalog-kicker{
        position:absolute;
        left:.72rem;
        top:.72rem;
        display:inline-flex;
        align-items:center;
        padding:.28rem .58rem;
        border-radius:999px;
        background:rgba(11,17,24,0.65);
        border:1px solid rgba(255,255,255,0.24);
        color:#fff;
        font-size:.7rem;
        font-weight:850;
        letter-spacing:.03em;
      }
      .training-catalog-body{padding:1rem 1rem .95rem}
      .training-catalog-title{
        margin:0;
        color:var(--brand-dark);
        font-size:1.12rem;
        font-weight:900;
        line-height:1.2;
        letter-spacing:-0.01em;
      }
      .training-catalog-desc{margin-top:.58rem;color:#54685a;line-height:1.62}
      .training-catalog-meta{margin-top:.78rem;display:flex;gap:.42rem;flex-wrap:wrap}
      .training-catalog-chip{
        display:inline-flex;
        align-items:center;
        padding:.22rem .54rem;
        border-radius:999px;
        background:rgba(31,143,74,0.08);
        border:1px solid rgba(31,143,74,0.16);
        color:#2e4638;
        font-size:.78rem;
        font-weight:800;
      }
      .training-catalog-foot{
        margin-top:.9rem;
        padding-top:.75rem;
        border-top:1px solid rgba(31,143,74,0.14);
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:.65rem;
      }
      .training-catalog-price{color:#3f5446;font-size:.85rem;font-weight:800}
      .training-catalog-cta{color:var(--brand-dark);font-size:.85rem;font-weight:900}

      /* Partners page v2 */
      .partners-page{
        --p-ink:#14231b;
        --p-soft:#4b5f53;
        --p-line:rgba(20,35,27,0.12);
        --p-gold:#b28a3d;
        background:#fbf9f3;
        color:var(--p-ink);
      }
      .partners-page [id]{scroll-margin-top:100px}
      .partners-section{padding:clamp(2.6rem,5vw,4rem) 0}
      .partners-section--white{
        background:#fff;
        border-top:1px solid var(--p-line);
        border-bottom:1px solid var(--p-line);
      }
      .partners-kicker{
        display:inline-flex;align-items:center;gap:.55rem;
        font-size:.71rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;
        color:var(--brand-dark);
      }
      .partners-kicker::before{content:"";width:26px;height:1px;background:var(--p-gold)}
      .partners-h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.65rem,3vw,2.3rem);
        line-height:1.15;letter-spacing:-.02em;font-weight:600;
        margin:.55rem 0 .7rem;color:var(--p-ink);
      }
      .partners-section-head{max-width:68ch;margin-bottom:clamp(1.5rem,3vw,2.3rem)}
      .partners-lead{max-width:70ch;margin:0;color:var(--p-soft);line-height:1.72}

      .partners-hero-panel-stat{
        display:flex;align-items:baseline;gap:.6rem;
        padding-bottom:.85rem;margin-bottom:.95rem;
        border-bottom:1px solid rgba(255,255,255,0.16);
      }
      .partners-hero-panel-stat strong{
        font-family:"Source Serif 4",Georgia,serif;
        font-size:2.35rem;font-weight:600;line-height:1;
        color:#f2d79a;letter-spacing:-.02em;
      }
      .partners-hero-panel-stat span{
        font-size:.72rem;font-weight:800;letter-spacing:.1em;
        text-transform:uppercase;color:rgba(255,255,255,0.72);line-height:1.35;
      }

      .partners-grid{
        display:flex;flex-wrap:wrap;justify-content:center;
        gap:1rem;
      }
      .partner-card{
        display:flex;flex-direction:column;min-width:0;
        flex:1 1 320px;max-width:430px;
        border-radius:18px;overflow:hidden;
        background:#fff;border:1px solid var(--p-line);
        box-shadow:0 16px 38px rgba(18,33,26,0.06);
        transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease;
      }
      .partner-card:hover{
        transform:translateY(-3px);
        border-color:rgba(31,143,74,0.32);
        box-shadow:0 24px 48px rgba(18,33,26,0.09);
      }
      .partner-card-media{
        position:relative;min-height:152px;
        display:flex;align-items:center;justify-content:center;
        padding:1.35rem 1.2rem;
        background:
          radial-gradient(280px 150px at 82% 0%, rgba(200,162,74,0.18), transparent 70%),
          linear-gradient(160deg,#f7f4ea 0%,#edf4ed 100%);
        border-bottom:1px solid var(--p-line);
      }
      .partner-card-media::after{
        content:"";position:absolute;inset:0;pointer-events:none;
        background-image:linear-gradient(90deg, rgba(20,35,27,0.035) 1px, transparent 1px);
        background-size:44px 100%;
        -webkit-mask-image:linear-gradient(180deg, rgba(0,0,0,.7), transparent 90%);
        mask-image:linear-gradient(180deg, rgba(0,0,0,.7), transparent 90%);
      }
      .partner-card-media img{
        position:relative;z-index:1;
        max-width:86%;max-height:120px;
        object-fit:contain;display:block;
      }
      .partner-monogram{
        position:relative;z-index:1;
        width:78px;height:78px;border-radius:20px;
        display:grid;place-items:center;
        background:#fff;border:1px solid rgba(31,143,74,0.24);
        box-shadow:0 12px 26px rgba(18,33,26,0.09);
        color:var(--brand-dark);
        font-family:"Source Serif 4",Georgia,serif;
        font-size:1.95rem;font-weight:600;line-height:1;
      }
      .partner-card-tag{
        position:absolute;top:.8rem;left:.8rem;z-index:2;
        display:inline-flex;align-items:center;
        padding:.24rem .6rem;border-radius:999px;
        background:rgba(255,255,255,0.92);
        border:1px solid rgba(31,143,74,0.22);
        color:var(--brand-dark);
        font-size:.68rem;font-weight:850;letter-spacing:.06em;text-transform:uppercase;
      }
      .partner-card-body{padding:1.1rem 1.15rem .95rem;flex:1 1 auto}
      .partner-card-body h3{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:1.18rem;font-weight:600;line-height:1.24;letter-spacing:-.01em;
        margin:0 0 .4rem;color:var(--p-ink);
        overflow-wrap:anywhere;
      }
      .partner-card-body p{margin:0;color:var(--p-soft);line-height:1.62;font-size:.92rem;overflow-wrap:anywhere}
      .partner-card-foot{
        display:flex;align-items:center;justify-content:space-between;gap:.75rem;
        padding:.78rem 1.15rem;
        border-top:1px solid var(--p-line);
        background:#fcfdfb;
      }
      .partner-card-link{
        display:inline-flex;align-items:center;gap:.35rem;
        color:var(--brand-dark);font-size:.85rem;font-weight:800;
        text-decoration:none;min-width:0;overflow-wrap:anywhere;
      }
      .partner-card-link:hover{text-decoration:underline;text-underline-offset:3px}
      .partner-card-link svg{width:14px;height:14px;flex:0 0 auto}
      .partner-card-note{font-size:.8rem;font-weight:750;color:#63776a}
      .partner-card-index{
        font-family:"Source Serif 4",Georgia,serif;
        font-size:.82rem;color:rgba(20,35,27,0.38);
      }

      .partners-benefits,
      .partners-steps{
        display:grid;
        grid-template-columns:repeat(3,minmax(0,1fr));
        gap:1rem;
      }
      .partners-benefit,
      .partners-step{
        padding:1.4rem 1.3rem;
        border-radius:16px;background:#fff;
        border:1px solid var(--p-line);
        box-shadow:0 14px 32px rgba(18,33,26,0.05);
      }
      .partners-benefit-mark{
        width:38px;height:38px;border-radius:11px;
        display:grid;place-items:center;
        background:rgba(31,143,74,0.1);color:var(--brand-dark);
        margin-bottom:.9rem;
      }
      .partners-benefit-mark svg{width:18px;height:18px}
      .partners-benefit h3,
      .partners-step h3{
        font-size:1rem;font-weight:800;line-height:1.32;
        margin:0 0 .4rem;color:var(--p-ink);
      }
      .partners-benefit p,
      .partners-step p{margin:0;color:var(--p-soft);line-height:1.66;font-size:.9rem}
      .partners-step-num{
        display:inline-grid;place-items:center;
        width:30px;height:30px;border-radius:50%;
        background:rgba(31,143,74,0.12);color:var(--brand-dark);
        font-size:.82rem;font-weight:900;line-height:1;
        margin-bottom:.8rem;
      }

      .partners-cta{
        position:relative;overflow:hidden;isolation:isolate;
        display:flex;align-items:center;justify-content:space-between;
        gap:1.5rem;flex-wrap:wrap;
        padding:clamp(1.7rem,4vw,2.8rem);
        border-radius:20px;
        background:
          radial-gradient(520px 260px at 88% 0%, rgba(200,162,74,0.24), transparent 64%),
          linear-gradient(135deg,#0b3a20 0%,#0f5d2a 62%,#12703a 100%);
        box-shadow:0 24px 56px rgba(11,58,32,0.18);
        color:#fff;
      }
      .partners-cta-copy{max-width:58ch}
      .partners-cta h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.5rem,2.6vw,2.05rem);
        font-weight:600;line-height:1.16;letter-spacing:-.02em;
        margin:.5rem 0 .55rem;color:#fff;
      }
      .partners-cta p{margin:0;color:rgba(255,255,255,0.84);line-height:1.66}
      .partners-cta .partners-kicker{color:#f2d79a}
      .partners-cta .partners-kicker::before{background:rgba(242,215,154,.8)}
      .partners-cta-actions{display:flex;gap:.6rem;flex-wrap:wrap}
      .partners-cta-actions .btn{
        border-radius:10px;padding:.76rem 1.2rem;
        font-weight:750;font-size:.9rem;
      }
      .partners-cta-actions .btn-light{background:#fff;color:#0d3d22;border-color:#fff}
      .partners-cta-actions .btn-light:hover{background:#f4f1e6;border-color:#f4f1e6;color:#0a2f1a}
      .partners-cta-actions .btn-outline-light{color:#fff;border-color:rgba(255,255,255,.55);background:rgba(255,255,255,.06)}
      .partners-cta-actions .btn-outline-light:hover{background:rgba(255,255,255,.14);border-color:rgba(255,255,255,.8)}

      .partners-empty{
        padding:clamp(1.9rem,4vw,2.8rem);
        border-radius:18px;text-align:center;
        background:#fff;border:1px dashed rgba(31,143,74,0.32);
      }
      .partners-empty h2{
        font-family:"Source Serif 4",Georgia,"Times New Roman",serif;
        font-size:clamp(1.3rem,2.2vw,1.6rem);font-weight:600;
        color:var(--p-ink);margin:0 0 .45rem;
      }
      .partners-empty p{margin:0 auto;max-width:52ch;color:var(--p-soft);line-height:1.65}

      @media (max-width:991.98px){
        .partners-benefits,
        .partners-steps{grid-template-columns:repeat(2,minmax(0,1fr))}
        .partners-cta{align-items:flex-start;flex-direction:column}
      }
      @media (max-width:767.98px){
        .partner-card{flex:1 1 100%;max-width:none}
        .partners-benefits,
        .partners-steps{grid-template-columns:1fr}
        .partners-page [id]{scroll-margin-top:84px}
        .partners-cta-actions .btn{flex:1 1 auto;text-align:center}
      }
      @media (max-width:575.98px){
        .partners-hero-panel{display:none}
      }

      /* Training show */
      .training-content-card{border-radius:18px;overflow:hidden;background:#fff;
        border:1px solid rgba(11,17,24,0.06);
        box-shadow:0 20px 50px rgba(11,17,24,0.08)
      }
      .training-hero-media{aspect-ratio:16/9;overflow:hidden;background:#f4f8f4}
      .training-hero-media img{width:100%;height:100%;object-fit:cover;display:block}
      .training-content{color:#24302a}
      .training-section-title{font-weight:900;color:var(--brand-dark);letter-spacing:-0.01em;
        margin:0 0 1rem
      }

      .training-media-card{border-radius:18px;overflow:hidden;background:#fff;
        border:1px solid rgba(11,17,24,0.06);
        box-shadow:0 20px 50px rgba(11,17,24,0.08)
      }
      .training-media-main{width:100%;display:block;height:480px}
      .training-media-card img.training-media-main{object-fit:cover;background:transparent}
      .training-media-card video.training-media-main{object-fit:contain;background:#000}
      .training-media-placeholder{height:480px;
        background:
          radial-gradient(closest-side at 18% 22%, rgba(31,143,74,0.16), transparent 66%),
          radial-gradient(closest-side at 82% 18%, rgba(31,143,74,0.10), transparent 62%),
          linear-gradient(180deg,rgba(31,143,74,0.03),rgba(31,143,74,0.06));
      }
      .training-media-meta{color:#223026}
      .training-media-kicker{font-weight:900;color:var(--brand-dark);letter-spacing:-0.01em}
      .training-media-link{color:var(--brand-dark);text-decoration:none;font-weight:850}
      .training-media-link:hover{text-decoration:underline}

      .training-thumbs{flex-wrap:nowrap;overflow-x:auto;scroll-snap-type:x mandatory;
        padding-bottom:6px;-webkit-overflow-scrolling:touch
      }
      .training-thumbs::-webkit-scrollbar{height:8px}
      .training-thumbs::-webkit-scrollbar-thumb{background:rgba(15,93,42,0.18);border-radius:999px}
      .training-thumb{cursor:pointer}
      .training-thumb{scroll-snap-align:start}
      .training-thumb img, .training-thumb video{width:112px;height:78px;object-fit:cover;border-radius:12px;
        border:2px solid transparent;
        box-shadow:0 18px 40px rgba(11,17,24,0.10);
        transition:border-color .22s ease, transform .22s ease
      }
      .training-thumb video{pointer-events:none;background:#000}
      .training-thumb:hover img, .training-thumb:hover video{transform:translateY(-2px)}
      .training-thumb[aria-current="true"] img,
      .training-thumb[aria-current="true"] video{border-color:var(--brand-green)}

      @media (max-width:991px){
        .training-media-main, .training-media-placeholder{height:320px}
        .training-thumb img, .training-thumb video{width:96px;height:68px}
      }
      .training-side-card{border-radius:18px;background:#fff;
        border:1px solid rgba(11,17,24,0.06);
        box-shadow:0 20px 50px rgba(11,17,24,0.08);
        padding:1.3rem 1.3rem
      }
      .training-side-title{font-weight:900;color:var(--brand-dark);letter-spacing:-0.01em;margin-bottom:1rem}
      .training-side-list{display:grid;gap:.7rem}
      .training-side-item{display:grid;grid-template-columns:132px 1fr;gap:1rem;align-items:start;
        padding:.7rem .75rem;border-radius:14px;
        background:rgba(31,143,74,0.04);
        border:1px solid rgba(31,143,74,0.10)
      }
      .training-side-label{color:rgba(15,93,42,0.72);font-weight:900;
        letter-spacing:.12em;text-transform:uppercase;font-size:.74rem
      }
      .training-side-value{color:#223026;font-weight:750;line-height:1.55}
      .training-perks{display:grid;gap:.55rem}
      .training-perk{position:relative;padding-left:18px;color:#223026}
      .training-perk::before{content:'';position:absolute;left:0;top:.55em;width:7px;height:7px;border-radius:999px;
        background:var(--brand-green);box-shadow:0 0 0 3px rgba(31,143,74,0.16)
      }

      .training-video-list{display:grid;gap:1rem}
      .training-video-item{display:grid;grid-template-columns:1.2fr 1fr;gap:1rem;align-items:start;
        padding:1rem;border-radius:16px;
        background:linear-gradient(180deg, rgba(31,143,74,0.03), #fff);
        border:1px solid rgba(11,17,24,0.06);
        box-shadow:0 18px 44px rgba(11,17,24,0.06)
      }
      .training-video-item video{width:100%;height:260px;display:block;border-radius:14px;
        background:#000;object-fit:contain
      }
      .training-video-body{padding:.2rem 0}
      .training-video-kicker{font-size:.74rem;font-weight:900;letter-spacing:.12em;
        text-transform:uppercase;color:rgba(15,93,42,0.72)
      }
      .training-video-desc{color:#2a3a30;line-height:1.7;margin-top:.5rem}
      @media (max-width:991px){
        .training-video-item{grid-template-columns:1fr}
        .training-video-item video{height:220px}
      }

      .training-cta-card{border-radius:18px;
        padding:1.15rem 1.15rem;
        background:linear-gradient(180deg, rgba(31,143,74,0.06), rgba(255,255,255,0.96));
        border:1px solid rgba(31,143,74,0.14);
        box-shadow:0 24px 60px rgba(11,17,24,0.08)
      }
      .training-cta-title{font-weight:900;color:var(--brand-dark);letter-spacing:-0.01em}
      .training-cta-sub{color:#516456;line-height:1.65;margin-top:.25rem}
      .training-question-modal .modal-dialog{--bs-modal-width:460px}
      .training-question-modal .modal-content{
        background:linear-gradient(180deg,
          color-mix(in srgb, #ffffff 92%, var(--brand-green) 8%),
          #ffffff
        );
        border:1px solid rgba(31,143,74,0.18);
      }
      .training-question-label{
        display:block;
        margin-bottom:.38rem;
        color:var(--brand-dark);
        font-size:.84rem;
        font-weight:850;
      }
      .training-question-modal .form-control{
        border-radius:10px;
        border:1px solid rgba(31,143,74,0.2);
      }
      .training-question-modal .form-control:focus{
        border-color:rgba(31,143,74,0.45);
        box-shadow:0 0 0 .18rem rgba(31,143,74,0.14);
      }
      .training-question-actions{display:flex;gap:.45rem;justify-content:flex-end;flex-wrap:wrap}
      .training-question-actions .btn{border-radius:999px;padding:.32rem .66rem;font-weight:850;font-size:.82rem}
      .training-question-send-btn{padding:.32rem .72rem!important}

      /* Training registration modal (compact multi-step) */
      .modal-backdrop{
        --bs-backdrop-bg: #0b1118;
        --bs-backdrop-opacity: .78;
      }
      @supports ((backdrop-filter: blur(8px)) or (-webkit-backdrop-filter: blur(8px))){
        .modal-backdrop.show{backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px)}
      }

      .training-register-modal .modal-content{
        background:linear-gradient(180deg,
          color-mix(in srgb, #ffffff 92%, var(--brand-green) 8%),
          #ffffff
        );
        border:1px solid rgba(31,143,74,0.18);
      }
      .training-register-modal .progress{background:rgba(31,143,74,0.12)}
      .training-register-modal .progress-bar{background:linear-gradient(90deg,var(--brand-green),var(--brand-dark))}
      .training-register-modal .btn,
      .training-register-success .btn{border-radius:12px;font-weight:900}

      .training-register-avatar{
        width:72px;height:72px;border-radius:999px;overflow:hidden;
        display:grid;place-items:center;position:relative;flex:0 0 auto;
        background:
          radial-gradient(closest-side at 30% 25%, rgba(31,143,74,0.18), transparent 62%),
          linear-gradient(180deg, rgba(31,143,74,0.06), rgba(255,255,255,0.95));
        border:1px solid rgba(31,143,74,0.18);
        box-shadow:0 18px 40px rgba(11,17,24,0.10);
      }
      .training-register-avatar img{width:100%;height:100%;object-fit:cover;display:none}
      .training-register-avatar.has-photo img{display:block}
      .training-register-avatar.has-photo .training-register-avatar-placeholder{display:none}
      .training-register-avatar--lg{width:88px;height:88px}
      .training-register-avatar-placeholder{
        font-weight:900;font-size:.74rem;letter-spacing:.06em;
        color:rgba(15,93,42,0.72);text-transform:uppercase
      }

      .training-register-success .modal-content{
        background:linear-gradient(180deg,
          color-mix(in srgb, #ffffff 92%, var(--brand-green) 8%),
          #ffffff
        );
        border:1px solid rgba(31,143,74,0.18);
      }

      /* Trainings cards - professional 'waoh' style */
      .training-card{border-radius:14px;overflow:hidden;background:#fff;border:1px solid rgba(11,17,24,0.04);box-shadow:0 24px 50px rgba(11,17,24,0.06);transition:transform .45s cubic-bezier(.2,.9,.2,1),box-shadow .45s}
      .training-card:hover{transform:translateY(-12px);box-shadow:0 40px 90px rgba(11,17,24,0.14)}
      .training-media{aspect-ratio:16/11;width:100%;overflow:hidden;background:linear-gradient(180deg,rgba(31,143,74,0.03),rgba(31,143,74,0.06));position:relative}
      .training-media img{width:100%;height:100%;object-fit:cover;display:block;transition:transform .9s cubic-bezier(.2,.9,.2,1)}
      .training-card:hover .training-media img{transform:scale(1.06)}
      .training-overlay{position:absolute;left:0;bottom:0;right:0;padding:.8rem 1rem;background:linear-gradient(180deg,transparent,rgba(0,0,0,0.12));color:#fff;display:flex;justify-content:space-between;align-items:flex-end}
      .training-title{font-size:1.05rem;font-weight:700;color:var(--brand-dark);margin-bottom:.35rem}
      .training-sub{color:#5f6b63;margin-bottom:.6rem}
      .training-meta{display:flex;gap:.6rem;align-items:center;font-size:.92rem}
      .training-badge{background:var(--brand-green);color:#fff;padding:.28rem .6rem;border-radius:999px;font-weight:700;font-size:.82rem;box-shadow:0 6px 18px rgba(31,143,74,0.12)}
      .training-cta{margin-top:.8rem}
      .training-cta .btn{border-radius:8px;padding:.45rem .75rem}

      /* Accessible focus rings */
      .site-nav-link:focus-visible,
      .hero-btn:focus-visible,
      .home-path-link:focus-visible,
      .home-section-link:focus-visible,
      .gallery-showcase-link:focus-visible,
      .gallery-slider:focus-visible,
      .footer-link:focus-visible,
      .footer-legal a:focus-visible{
        outline:3px solid #f5c542;
        outline-offset:3px;
        border-radius:6px;
      }

      /* Reveal animation (staggered) */
      .reveal{opacity:0;transform:translateY(18px) scale(.995);transition:opacity .6s ease,transform .6s cubic-bezier(.2,.9,.2,1)}
      .reveal.visible{opacity:1;transform:none}
      /* EDBA : le contenu reste visible même si l'observateur d'animation échoue sur mobile. */
      .edba .reveal{opacity:1;transform:none}
      .training-meta .muted{color:#6b7570}
      /* Footer */
      /* Footer — vert profond de la charte */
      .site-footer{
        flex:0 0 auto;
        color:rgba(255,255,255,0.86);
        border-top:1px solid rgba(242,215,154,0.34);
        background:
          radial-gradient(72% 120% at 8% 0%, rgba(31,143,74,0.52) 0%, rgba(31,143,74,0) 62%),
          radial-gradient(60% 100% at 94% 100%, rgba(178,138,61,0.16) 0%, rgba(178,138,61,0) 70%),
          linear-gradient(158deg, #0e4f27 0%, #0b3f1f 54%, #082f17 100%);
      }
      .footer-shell{padding:2.2rem 0 1.1rem}
      .footer-brand-card{
        border-radius:16px;
        padding:1rem 1.05rem;
        background:rgba(255,255,255,0.07);
        border:1px solid rgba(255,255,255,0.16);
        box-shadow:0 16px 38px rgba(3,15,9,0.26);
        backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);
      }
      .footer-brand{display:flex;align-items:center;gap:.75rem;font-weight:800;color:#fff;white-space:nowrap}
      .footer-brand img{
        width:34px;height:34px;object-fit:contain;flex:0 0 auto;
        background:linear-gradient(150deg,#0b4423 0%,#052914 100%);
        border:1px solid rgba(242,215,154,0.5);border-radius:9px;padding:3px;
        box-shadow:0 6px 16px rgba(3,15,9,0.32);
        filter:contrast(1.08) saturate(1.1) brightness(1.03);
      }
      .footer-brand span{font-family:"Source Serif 4",Georgia,"Times New Roman",serif;font-size:1.02rem;letter-spacing:-.01em}
      .footer-tagline{margin-top:.62rem;color:rgba(255,255,255,0.79);line-height:1.62;font-size:.93rem}
      .footer-meta{margin-top:.55rem;color:rgba(242,215,154,0.95);font-size:.8rem;font-weight:750;letter-spacing:.05em;text-transform:uppercase}

      .footer-col-title{
        margin-bottom:.65rem;
        color:#f2d79a;
        font-size:.74rem;
        font-weight:900;
        letter-spacing:.11em;
        text-transform:uppercase;
      }
      .footer-links{display:grid;gap:.42rem}
      .footer-link{
        color:rgba(255,255,255,0.82);
        text-decoration:none;
        font-weight:700;
        font-size:.93rem;
        transition:color .2s ease, transform .2s ease;
      }
      .footer-link:hover{color:#fff;text-decoration:underline;text-underline-offset:3px;transform:translateX(2px)}

      .footer-newsletter-box{
        border-radius:14px;
        padding:.95rem;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.17);
      }
      .footer-note{color:rgba(255,255,255,0.78);font-size:.88rem;line-height:1.58;margin-bottom:.58rem}
      .footer-newsletter-form{display:grid;gap:.5rem}
      .footer-newsletter-row{display:grid;grid-template-columns:1fr auto;gap:.45rem;align-items:center}
      .footer-newsletter .form-control{
        border:1px solid rgba(255,255,255,0.4);
        background:#fff;
        color:#14261b;
        min-height:40px;
        padding:.48rem .72rem;
      }
      .footer-newsletter .form-control::placeholder{color:#56695c}
      .footer-newsletter .form-control:focus{border-color:#f2d79a;box-shadow:0 0 0 .18rem rgba(242,215,154,0.26)}
      .footer-newsletter .btn{font-weight:800;border-radius:8px;min-height:40px;padding:.45rem .78rem}
      .footer-newsletter .btn-success{background:#f2d79a;border-color:#f2d79a;color:#0b3f1f}
      .footer-newsletter .btn-success:hover,.footer-newsletter .btn-success:focus{background:#fff;border-color:#fff;color:#0b3f1f}
      .footer-consent{color:rgba(255,255,255,0.6);font-size:.77rem;line-height:1.4}
      .site-footer .text-success-emphasis{color:#dcf8c6!important}
      .site-footer .text-danger{color:#ffd7d0!important}

      .footer-divider{height:1px;background:rgba(255,255,255,0.16);margin:1.2rem 0 .9rem}
      .footer-bottom-row{display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap}
      .footer-small{color:rgba(255,255,255,0.7);font-size:.88rem}
      .footer-legal{display:flex;gap:.6rem;align-items:center;flex-wrap:wrap}
      .footer-legal a{color:rgba(255,255,255,0.78);text-decoration:none;font-weight:700;transition:color .2s ease}
      .footer-legal a:hover{text-decoration:underline;color:#fff}

      .footer-social{display:flex;gap:.45rem;align-items:center}
      .footer-social a{
        display:inline-flex;align-items:center;justify-content:center;
        width:32px;height:32px;border-radius:10px;
        color:#fff;
        background:rgba(255,255,255,0.08);
        border:1px solid rgba(255,255,255,0.2);
        text-decoration:none;
        transition:background .2s ease, border-color .2s ease, transform .2s ease;
      }
      .footer-social a:hover{background:rgba(255,255,255,0.18);border-color:rgba(242,215,154,0.6);transform:translateY(-1px)}
      .footer-social svg{display:block}

      @media (max-width:767px){
        .footer-newsletter-row{grid-template-columns:1fr}
        .footer-bottom-row{justify-content:center;text-align:center}
        .footer-social{justify-content:center}
      }

      /* Featured card (home) */
      .featured-gallery{position:relative}
      .featured-gallery::before{content:'';position:absolute;inset:0;pointer-events:none;
        background:linear-gradient(180deg,rgba(31,143,74,0.06),rgba(31,143,74,0.00) 62%)
      }
      .featured-gallery .container,
      .featured-gallery .container-fluid{position:relative;z-index:1}
      .featured-copy{max-width:560px}
      .featured-card{border-radius:18px;overflow:hidden;background:#fff;box-shadow:0 20px 40px rgba(11,17,24,0.06);
        border:1px solid rgba(11,17,24,0.06)
      }
      .featured-media{aspect-ratio:16/10;width:100%;background:#f7faf7;display:block}
      .featured-img{width:100%;height:100%;object-fit:cover;display:block}
      .featured-caption{padding:1.25rem 1.5rem;background:#fff}
      .featured-caption h3{color:var(--brand-dark);font-weight:700;margin-bottom:.35rem}
      .featured-caption p{color:#556b56;margin-bottom:.9rem}
      .btn-success{background:var(--brand-green);border-color:var(--brand-dark);color:#fff}
      .btn-success:hover{background:color-mix(in srgb, var(--brand-green) 85%, black 15%)}
      .feature-list{list-style:none;padding-left:0;margin-top:0}
      .feature-list li{position:relative;padding-left:26px;margin-bottom:1.1rem}
      .feature-list li::before{content:'';position:absolute;left:0;top:6px;width:10px;height:10px;border-radius:50%;background:var(--brand-green);box-shadow:0 1px 0 rgba(0,0,0,0.06)}
      .feature-list .muted{color:#6c757d;font-size:.95rem}

      /* Section badge and refined typography */
      .section-badge{display:inline-block;background:rgba(31,143,74,0.1);color:var(--brand-dark);padding:.3rem .65rem;border-radius:999px;font-size:.8rem;font-weight:600;margin-bottom:.75rem}
      .featured-gallery h2{font-size:1.95rem;font-weight:900;letter-spacing:-0.02em;line-height:1.12}
      .featured-gallery p{color:#495b4a;line-height:1.65}
      .feature-link{display:inline-block;color:var(--brand-dark);font-weight:600;font-size:.92rem;text-decoration:none;margin-top:.45rem}
      .feature-link:hover{text-decoration:underline;color:color-mix(in srgb, var(--brand-dark) 85%, black 15%)}

      /* Featured gallery — feature grid (scoped) */
      .featured-gallery .feature-list{display:grid;grid-template-columns:1fr;gap:.75rem}
      .featured-gallery .feature-list li{margin:0;border-radius:14px;
        padding:.85rem 1rem .85rem 2.15rem;
        background:rgba(31,143,74,0.05);
        border:1px solid rgba(31,143,74,0.14)
      }
      .featured-gallery .feature-list li::before{left:.95rem;top:1.05rem}
      @media (min-width:768px){
        .featured-gallery .feature-list{grid-template-columns:repeat(2,minmax(0,1fr))}
      .featured-gallery .feature-list li:nth-child(3){grid-column:1 / -1}
      }

      .gallery-showcase{
        border-radius:22px;
        padding:clamp(1.15rem, 2vw, 1.8rem);
        background:linear-gradient(180deg, #ffffff, #f7fcf8);
        border:1px solid rgba(31,143,74,0.14);
        box-shadow:0 20px 56px rgba(11,17,24,0.07);
      }
      .gallery-showcase-title{
        color:var(--brand-dark);
        font-size:clamp(1.35rem, 2.4vw, 1.95rem);
        font-weight:900;
        line-height:1.15;
        letter-spacing:-0.01em;
      }
      .gallery-showcase-copy{
        color:#4d6153;
        line-height:1.63;
        max-width:50ch;
      }
      .gallery-showcase-link{
        display:inline-flex;
        align-items:center;
        gap:.35rem;
        color:var(--brand-dark);
        font-weight:850;
        text-decoration:none;
      }
      .gallery-showcase-link:hover{text-decoration:underline}

      .gallery-slider{
        display:block;
        border-radius:18px;
        overflow:hidden;
        border:1px solid rgba(31,143,74,0.18);
        background:#fff;
        text-decoration:none;
        box-shadow:0 24px 64px rgba(11,17,24,0.12);
        transition:transform .3s ease, box-shadow .3s ease;
      }
      .gallery-slider:hover{
        transform:translateY(-4px);
        box-shadow:0 30px 72px rgba(11,17,24,0.16);
      }
      .gallery-slider-stage{
        position:relative;
        aspect-ratio:16/10;
        background:linear-gradient(180deg,rgba(31,143,74,0.08),rgba(31,143,74,0.02));
      }
      .gallery-slide{
        position:absolute;
        inset:0;
        width:100%;
        height:100%;
        object-fit:cover;
        opacity:0;
        transition:opacity .9s cubic-bezier(.22,.61,.36,1);
      }
      .gallery-slide.is-active{opacity:1}
      .gallery-slider-footer{
        display:flex;
        align-items:center;
        justify-content:space-between;
        gap:1rem;
        padding:.72rem .85rem;
        color:#1f3427;
        font-size:.9rem;
        font-weight:800;
      }
      .gallery-slider-cta{
        color:var(--brand-dark);
        font-size:.82rem;
        font-weight:900;
      }
      .gallery-slider--empty{
        min-height:240px;
        display:grid;
        place-items:center;
      }
      .gallery-empty{
        padding:1rem 1.2rem;
        color:#405649;
        font-weight:700;
        text-align:center;
      }

      /* Gallery page */
      .gallery-page-hero{
        background:linear-gradient(180deg, rgba(31,143,74,0.07), rgba(31,143,74,0));
      }
      .gallery-page-head{
        display:flex;
        align-items:flex-end;
        justify-content:space-between;
        gap:1.25rem;
        flex-wrap:wrap;
      }
      .gallery-page-head h1{
        color:var(--brand-dark);
        font-weight:900;
        letter-spacing:-0.02em;
        margin:0;
      }
      .gallery-page-head p{
        color:#4f6455;
        max-width:65ch;
        line-height:1.65;
      }
      .gallery-page-stats{
        display:flex;
        gap:.55rem;
        flex-wrap:wrap;
      }
      .gallery-page-stat{
        min-width:86px;
        border-radius:12px;
        padding:.45rem .6rem;
        background:#fff;
        border:1px solid rgba(31,143,74,0.16);
        box-shadow:0 10px 24px rgba(11,17,24,0.06);
      }
      .gallery-page-stat strong{
        display:block;
        font-size:1.02rem;
        font-weight:900;
        color:var(--brand-dark);
        line-height:1.1;
      }
      .gallery-page-stat span{
        display:block;
        margin-top:.15rem;
        font-size:.79rem;
        color:#627668;
      }
      .gallery-page-nav{
        display:flex;
        gap:.45rem;
        flex-wrap:wrap;
      }
      .gallery-page-nav-link{
        display:inline-flex;
        align-items:center;
        padding:.3rem .68rem;
        border-radius:999px;
        text-decoration:none;
        color:#2b4335;
        font-weight:800;
        font-size:.84rem;
        background:#fff;
        border:1px solid rgba(31,143,74,0.16);
      }
      .gallery-page-nav-link:hover{text-decoration:none;color:var(--brand-dark);background:rgba(31,143,74,0.08)}

      .gallery-group{margin-bottom:2.15rem}
      .gallery-group:last-child{margin-bottom:0}
      .gallery-group-head{margin-bottom:.9rem}
      .gallery-group-badge{
        display:inline-flex;
        align-items:center;
        padding:.22rem .6rem;
        border-radius:999px;
        background:rgba(31,143,74,0.1);
        border:1px solid rgba(31,143,74,0.18);
        color:var(--brand-dark);
        font-size:.74rem;
        font-weight:850;
        letter-spacing:.03em;
      }
      .gallery-group-head h2{
        margin:.55rem 0 .2rem;
        color:var(--brand-dark);
        font-weight:900;
        font-size:clamp(1.2rem, 2vw, 1.55rem);
        letter-spacing:-0.01em;
      }
      .gallery-group-head p{margin:0;color:#576b5d;line-height:1.62;max-width:72ch}

      .gallery-grid{
        display:grid;
        grid-template-columns:repeat(2,minmax(0,1fr));
        gap:.75rem;
      }
      @media (min-width:768px){
        .gallery-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
      }
      @media (min-width:1200px){
        .gallery-grid{grid-template-columns:repeat(4,minmax(0,1fr))}
      }

      .gallery-card{
        position:relative;
        display:block;
        width:100%;
        border:0;
        padding:0;
        border-radius:14px;
        overflow:hidden;
        background:#fff;
        box-shadow:0 14px 34px rgba(11,17,24,0.09);
        cursor:pointer;
      }
      .gallery-card::after{
        content:'';
        position:absolute;
        inset:0;
        background:linear-gradient(180deg, rgba(0,0,0,0) 55%, rgba(0,0,0,0.16));
        opacity:0;
        transition:opacity .25s ease;
      }
      .gallery-card img{
        width:100%;
        height:100%;
        min-height:170px;
        max-height:235px;
        object-fit:cover;
        display:block;
        transition:transform .5s ease;
      }
      .gallery-card:hover img{transform:scale(1.04)}
      .gallery-card:hover::after{opacity:1}
      .gallery-card--wide{grid-column:span 2}
      .gallery-card--wide img{max-height:265px}

      .gallery-lightbox-content{
        border-radius:16px;
        overflow:hidden;
        border:1px solid rgba(31,143,74,0.18);
      }
      .gallery-lightbox-image{
        width:100%;
        max-height:78vh;
        object-fit:contain;
        display:block;
        background:#0f1613;
      }
      @media (max-width:767px){
        .gallery-card--wide{grid-column:span 1}
      }

      /* Featured empty state */
      .featured-card--empty{min-height:340px;display:flex;align-items:center;justify-content:center;
        background:
          radial-gradient(closest-side at 18% 22%, rgba(31,143,74,0.18), transparent 66%),
          radial-gradient(closest-side at 82% 18%, rgba(31,143,74,0.12), transparent 62%),
          linear-gradient(180deg, rgba(31,143,74,0.06), rgba(255,255,255,0.96));
      }
      .featured-empty{max-width:380px;padding:2.1rem 1.7rem}
      .featured-empty-icon{width:60px;height:60px;border-radius:18px;display:inline-flex;align-items:center;justify-content:center;
        background:rgba(31,143,74,0.10);
        border:1px solid rgba(31,143,74,0.16);
        font-size:1.65rem
      }
      .featured-card--empty h3{color:var(--brand-dark);font-weight:900;letter-spacing:-0.01em}

      /* Featured hover & sizing */
      .featured-card{transition:transform .45s cubic-bezier(.2,.9,.2,1),box-shadow .45s}
      .featured-card:hover{transform:translateY(-8px);box-shadow:0 28px 60px rgba(11,17,24,0.12)}
      .featured-card .featured-img{transition:transform .7s cubic-bezier(.2,.9,.2,1)}
      .featured-card:hover .featured-img{transform:scale(1.04)}
      .featured-card{width:100%;max-width:600px}

      /* Bloc EDBA (accueil + page programme) */
      .hp-edba{
        position:relative;overflow:hidden;
        background:linear-gradient(135deg,#f7f3e8 0%,#fff 55%,#f1f6ef 100%);
        border-top:1px solid var(--hp-line);border-bottom:1px solid var(--hp-line);
      }
      .hp-edba::before{
        content:"";position:absolute;right:-140px;top:-180px;width:460px;height:460px;border-radius:50%;
        pointer-events:none;background:radial-gradient(circle,rgba(242,215,154,.34) 0%,rgba(242,215,154,0) 64%);
      }
      .hp-edba-grid{position:relative;display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:clamp(1.6rem,4vw,3rem);align-items:center}
      .hp-edba .hp-kicker{color:#9a6b12}
      .hp-edba .hp-kicker::before{background:#c9992e}
      .hp-edba-title{font-family:"Source Serif 4",Georgia,serif;font-size:clamp(1.5rem,3vw,2.25rem);line-height:1.22;font-weight:800;color:var(--brand-dark);letter-spacing:-.02em}
      .hp-edba-lead{margin-top:.9rem;color:#43554a;line-height:1.75}
      .hp-edba-actions{margin-top:1.3rem;display:flex;gap:.7rem;flex-wrap:wrap}
      .hp-edba-actions .btn{
        border-radius:10px;padding:.76rem 1.2rem;font-weight:750;font-size:.9rem;
        transition:background .2s ease,border-color .2s ease,color .2s ease;
      }
      .hp-edba-actions .btn-edba{background:var(--brand-dark);border:1px solid var(--brand-dark);color:#fff}
      .hp-edba-actions .btn-edba:hover{background:var(--brand-green);border-color:var(--brand-green);color:#fff}
      .hp-edba-actions .btn-outline-edba{background:transparent;border:1px solid rgba(15,93,42,.4);color:var(--brand-dark)}
      .hp-edba-actions .btn-outline-edba:hover{background:rgba(31,143,74,.08);border-color:var(--brand-dark);color:var(--brand-dark)}
      .hp-edba-panel{display:grid;gap:.7rem}
      .hp-edba-item{display:flex;gap:.85rem;align-items:flex-start;padding:.9rem 1rem;border-radius:12px;background:#fff;border:1px solid rgba(31,143,74,.16)}
      .hp-edba-item-num{flex:0 0 auto;font-family:"Source Serif 4",Georgia,serif;font-size:.86rem;font-weight:700;color:#a8761b}
      .hp-edba-item strong{display:block;font-size:.94rem;font-weight:800;color:var(--brand-dark)}
      .hp-edba-item span{display:block;font-size:.84rem;line-height:1.55;color:#5a6b5f}
      /* Contenu EDBA */
      .edba{color:#22342a}
      .edba-hero{position:relative;overflow:hidden;padding:clamp(1.6rem,4vw,2.6rem);border-radius:18px;color:#fff;background:linear-gradient(135deg,#0b3a20 0%,#0f5d2a 55%,#12703a 100%)}
      .edba-hero::before{content:"";position:absolute;right:-150px;top:-220px;width:520px;height:520px;border-radius:50%;pointer-events:none;background:radial-gradient(circle,rgba(242,215,154,.22) 0%,rgba(242,215,154,0) 62%)}
      .edba-kicker{position:relative;display:inline-block;margin-bottom:.7rem;color:#f2d79a;font-size:.75rem;font-weight:850;letter-spacing:.11em;text-transform:uppercase}
      .edba-hero-title{position:relative;font-family:"Source Serif 4",Georgia,serif;font-size:clamp(1.5rem,3.2vw,2.3rem);line-height:1.22;font-weight:800;letter-spacing:-.02em;margin:0 0 .75rem}
      .edba-hero-lead{position:relative;max-width:70ch;color:rgba(255,255,255,.86);line-height:1.7;margin:0}
      .edba-partners{position:relative;margin:1.1rem 0 0;padding-top:.9rem;border-top:1px solid rgba(255,255,255,.2);font-size:.85rem;font-weight:700;color:#f2d79a}
      .edba-section{margin-top:2.1rem}
      .edba-h3{font-family:"Source Serif 4",Georgia,serif;font-size:clamp(1.25rem,2.2vw,1.6rem);font-weight:800;color:var(--brand-dark);letter-spacing:-.01em;margin:0 0 1rem}
      .edba-h3--spaced{margin-top:1.7rem}
      .edba-intro{max-width:80ch;color:#4c5f52;line-height:1.75;margin:0 0 1rem}
      .edba-card-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem}
      .edba-card{padding:1.2rem;border-radius:14px;background:#fff;border:1px solid rgba(31,143,74,.16)}
      .edba-card-num{display:inline-block;margin-bottom:.55rem;font-family:"Source Serif 4",Georgia,serif;font-size:.85rem;font-weight:800;color:#a8761b}
      .edba-card h4{font-size:1rem;font-weight:850;line-height:1.35;color:var(--brand-dark);margin:0 0 .55rem}
      .edba-card p{font-size:.88rem;line-height:1.65;color:#55675b;margin:0}
      .edba-timeline{display:grid;gap:1rem}
      .edba-phase{padding:1.25rem 1.3rem;border-radius:14px;background:#fff;border:1px solid rgba(31,143,74,.16);border-left:4px solid var(--brand-green)}
      .edba-phase-tag{display:inline-block;padding:.25rem .6rem;border-radius:999px;background:rgba(31,143,74,.1);color:var(--brand-dark);font-size:.75rem;font-weight:850;letter-spacing:.02em}
      .edba-phase h4{font-size:1.05rem;font-weight:850;color:var(--brand-dark);margin:.7rem 0 .5rem}
      .edba-phase p{font-size:.89rem;line-height:1.7;color:#55675b;margin:0 0 .8rem}
      .edba-phase-note{font-size:.82rem!important;color:#7a8a7f!important}
      .edba-seminars{list-style:none;margin:0;padding:0;display:grid;gap:.4rem}
      .edba-seminars li{padding:.55rem .7rem;border-radius:8px;background:rgba(31,143,74,.05);font-size:.88rem;line-height:1.5}
      .edba-seminars strong{display:inline-block;min-width:2.6rem;font-weight:850;color:var(--brand-dark)}
      .edba-leads{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:.8rem;margin-bottom:1rem}
      .edba-lead{padding:.9rem 1rem;border-radius:12px;background:rgba(31,143,74,.06);border:1px solid rgba(31,143,74,.14)}
      .edba-lead strong{display:block;font-weight:850;color:var(--brand-dark);line-height:1.35}
      .edba-lead span{display:block;font-size:.84rem;line-height:1.5;color:#5f7165}
      /* Direction du conseil : cartes horizontales compactes, zoom sobre au survol */
      .edba-leads--feature{grid-template-columns:repeat(2,minmax(0,1fr));gap:.9rem;max-width:860px;margin:0 0 1.5rem}
      .edba-lead--feature,.edba-person{
        position:relative;display:grid;grid-template-columns:160px minmax(0,1fr);
        align-items:center;gap:1rem;padding:1rem 1.15rem;
        background:#fff;border:1px solid rgba(31,143,74,.18);border-radius:12px;overflow:hidden;
      }
      .edba-lead--feature::before{content:'';position:absolute;left:0;top:1rem;bottom:1rem;width:3px;border-radius:0 3px 3px 0;background:var(--brand-green)}
      .edba-lead-media{
        position:relative;width:160px;height:160px;border-radius:10px;overflow:hidden;
        background:linear-gradient(160deg,rgba(31,143,74,.1),rgba(242,215,154,.16));
      }
      .edba-lead-media img{display:block;width:100%;height:100%;object-fit:cover;object-position:center 30%;transition:transform .45s cubic-bezier(.2,.9,.2,1)}
      .edba-lead-media::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 55%,rgba(17,74,39,.42));opacity:0;transition:opacity .35s ease}
      .edba-lead--feature:hover .edba-lead-media img,
      .edba-person:hover .edba-lead-media img{transform:scale(1.07)}
      .edba-lead--feature:hover .edba-lead-media::after,
      .edba-person:hover .edba-lead-media::after{opacity:1}
      .edba-lead-copy{padding:0}
      .edba-lead-index{display:inline-block;margin-bottom:.4rem;font-size:.7rem;font-weight:850;letter-spacing:.14em;color:#a8761b}
      .edba-lead-copy strong{font-size:1rem;font-weight:850;color:var(--brand-dark);line-height:1.3}
      .edba-lead-copy span:not(.edba-lead-index){margin-top:.35rem;font-size:.86rem;line-height:1.55;color:#5f7165}
      /* Intervenants : losange doré neutre, sans trait latéral ni numérotation */
      .edba-people{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.9rem;max-width:860px;margin:0 0 1.5rem}
      .edba-person{
        background:linear-gradient(180deg,#fff 60%,rgba(242,215,154,.12));
        border-color:rgba(168,118,27,.28);
      }
      .edba-person::before{
        content:'';position:absolute;left:2rem;top:2rem;z-index:1;
        width:14px;height:14px;transform:rotate(45deg);border-radius:2px;
        background:rgba(255,255,255,.95);border:1px solid rgba(168,118,27,.6);
        box-shadow:0 2px 6px rgba(17,74,39,.1);
      }
      .edba-person:hover{border-color:rgba(168,118,27,.5)}
      .edba-split{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.6rem}
      .edba-list{margin:0;padding-left:1.1rem;color:#4c5f52}
      .edba-list li{padding:.3rem 0;line-height:1.65;font-size:.9rem}
      .edba-contacts{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1rem}
      .edba-contact{padding:1.1rem 1.2rem;border-radius:14px;background:#fff;border:1px solid rgba(31,143,74,.16);display:grid;gap:.3rem}
      .edba-contact-label{display:inline-block;font-size:.75rem;font-weight:850;letter-spacing:.08em;text-transform:uppercase;color:#a8761b}
      .edba-contact strong{color:var(--brand-dark);font-size:.98rem;font-weight:850;line-height:1.35}
      .edba-contact span{font-size:.87rem;line-height:1.55;color:#55675b}
      .edba-contact a{color:var(--brand-dark);text-decoration:underline;text-underline-offset:2px}
      .edba-cta{margin-top:2rem;padding:1.2rem 1.3rem;border-radius:14px;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;color:#fff;background:linear-gradient(90deg,var(--brand-green),var(--brand-dark))}
      .edba-cta p{margin:0;font-weight:750}
      .edba-cta .btn{border-radius:10px;font-weight:750}

      /* Portraits et composants EDBA */
      .edba-hero-copy{position:relative;z-index:1;max-width:78ch}
      .edba-hero-meta{position:relative;display:flex;flex-wrap:wrap;gap:.6rem;margin-top:1.2rem}
      .edba-hero-meta>span{display:grid;gap:.1rem;padding:.6rem .9rem;border-radius:10px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.22)}
      .edba-hero-meta strong{font-family:"Source Serif 4",Georgia,serif;font-size:1.05rem;line-height:1.2;color:#f2d79a}
      .edba-hero-meta small{font-size:.72rem;letter-spacing:.03em;color:rgba(255,255,255,.75)}
      .edba-subtitle{margin:1.4rem 0 .7rem;font-size:.95rem;font-weight:850;color:var(--brand-dark)}
      .edba-note{margin:0 0 .8rem;font-size:.8rem;color:#718176}
      .edba-lead--photo{display:flex;align-items:center;gap:.9rem}
      .edba-lead--photo img{flex:0 0 62px;width:62px;height:62px;border-radius:50%;object-fit:cover;object-position:center 30%;border:2px solid rgba(31,143,74,.2);background:#fff}
      .edba-lead--photo div{min-width:0}
      /* Les .edba-person partagent le modèle horizontal .edba-lead--feature ci-dessus. */
      .edba-council{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:.65rem}
      .edba-council-card{
        position:relative;min-width:0;padding:.85rem .95rem .85rem 1.1rem;
        border-radius:10px;background:#fff;border:1px solid rgba(31,143,74,.14);
      }
      .edba-council-card::before{
        content:'';position:absolute;left:0;top:.85rem;bottom:.85rem;width:3px;
        border-radius:0 3px 3px 0;background:var(--brand-green);
      }
      .edba-council-card strong{display:block;font-size:.86rem;font-weight:800;color:var(--brand-dark);line-height:1.35}
      .edba-council-card span{display:block;margin-top:.1rem;font-size:.77rem;line-height:1.45;color:#5f7165}
      .edba-council-card small{display:block;margin-top:.18rem;font-size:.7rem;font-weight:750;color:#a8761b}

      /* Animations sobres : apparition en cascade, survol sans ombre ni balayage */
      @keyframes edbaItemIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
      .edba-card,.edba-person,.edba-council-card,.edba-lead{transition:transform .25s ease,border-color .25s ease,background-color .25s ease}
      .edba-card:hover,.edba-person:hover,.edba-council-card:hover,.edba-lead:hover{transform:translateY(-2px);border-color:rgba(31,143,74,.35)}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead){animation:edbaItemIn .45s cubic-bezier(.2,.9,.2,1) backwards}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead):nth-child(2){animation-delay:.06s}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead):nth-child(3){animation-delay:.12s}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead):nth-child(4){animation-delay:.18s}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead):nth-child(5){animation-delay:.24s}
      .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead):nth-child(n+6){animation-delay:.3s}
      @media (prefers-reduced-motion: reduce){
        .edba .reveal.visible :is(.edba-card,.edba-phase,.edba-person,.edba-council-card,.edba-lead){animation:none}
        .edba-card,.edba-person,.edba-council-card,.edba-lead{transition:none}
        .edba-card:hover,.edba-person:hover,.edba-council-card:hover,.edba-lead:hover{transform:none}
        .edba-lead-media img,.edba-lead-media::after{transition:none}
        .edba-lead--feature:hover .edba-lead-media img,
        .edba-person:hover .edba-lead-media img{transform:none}
      }
      @media (max-width:991px){
        .hp-edba-grid{grid-template-columns:1fr}
        .edba-card-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
        .edba-split,.edba-contacts{grid-template-columns:1fr}
        .edba-lead--feature,.edba-person{grid-template-columns:1fr;justify-items:start;gap:.85rem;padding:.9rem}
        .edba-lead-media{width:150px;height:150px}
      }
      @media (max-width:575px){
        .hp-edba-actions .btn,.edba-cta .btn{width:100%;text-align:center}
        .edba-card-grid,.edba-council{grid-template-columns:1fr}
        .edba-leads--feature,.edba-people{grid-template-columns:1fr;max-width:none;gap:.9rem}
        .edba-hero-meta>span{flex:1 1 45%}
      }

      @media (prefers-reduced-motion: reduce){
        .hero::after{animation:none}
        .emoji-twinkle{animation:none}
        .footer-newsletter .btn, .footer-social a, .footer-social a svg{transition:none}
        .footer-link, .footer-legal a{transition:none}
        .training-catalog-card, .training-catalog-media img, .training-catalog-chip, .partner-card, .trainings-tab{transition:none}
        .trainings-tabs-glider{transition:none}
        [data-tab-copy]{transition:none}
        .trainings-panel.is-active .training-catalog-card,
        .trainings-panel.is-active .lime-ov{animation:none}
        .training-hero-back{transition:none}
        .training-hero-bg-video{transition:none}
        .training-thumb img, .training-thumb video{transition:none}
      }
    </style>
    <noscript>
      <style>.reveal{opacity:1!important;transform:none!important}</style>
    </noscript>
    @if(request()->routeIs('home'))
      <link rel="preload" as="image" href="{{ asset('assets/accueil.webp') }}" type="image/webp" fetchpriority="high">
    @endif
  </head>
  <body>
    @php
      $isAdminSpace = request()->is('admin/*');
      $isAdminEntreSpace = request()->is('admin/entreprenariat*');
    @endphp
    <nav class="navbar navbar-expand-lg site-nav {{ $isAdminSpace ? 'site-nav--admin' : '' }}" aria-label="Navigation principale">
      <div class="container px-3 px-md-4">
        @if($isAdminSpace)
          <span class="navbar-brand" role="img" aria-label="Éditions Qui Soli Deo — administration">
            <span class="brand-mark" aria-hidden="true">
              <img src="/assets/quisolideo-logo.png?v=20261114" alt="" class="brand-logo" width="46" height="46" decoding="async">
            </span>
            <span class="brand-text">
              <span class="brand-title">Éditions Qui Soli Deo</span>
            </span>
          </span>
        @else
          <a class="navbar-brand" href="{{ route('home') }}" aria-label="Éditions Qui Soli Deo — accueil">
            <span class="brand-mark" aria-hidden="true">
              <img src="/assets/quisolideo-logo.png?v=20261114" alt="" class="brand-logo" width="46" height="46" decoding="async">
            </span>
            <span class="brand-text">
              <span class="brand-title">Éditions Qui Soli Deo</span>
            </span>
          </a>
        @endif

        <button class="navbar-toggler {{ $isAdminSpace ? 'd-none' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavbar" aria-controls="siteNavbar" aria-expanded="false" aria-label="Ouvrir le menu">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="siteNavbar">
          @if(!$isAdminSpace)
            <div class="site-nav-links">
              <a class="site-nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Accueil</a>
              <a class="site-nav-link {{ request()->routeIs('about') ? 'is-active' : '' }}" href="{{ route('about') }}">À propos</a>
              <a class="site-nav-link {{ request()->routeIs('trainings.*') ? 'is-active' : '' }}" href="{{ route('trainings.index') }}">Formations</a>
              <a class="site-nav-link {{ request()->routeIs('partners.*') ? 'is-active' : '' }}" href="{{ route('partners.index') }}">Partenaires</a>
            </div>

            <div class="site-nav-actions">
              <a class="site-nav-link nav-contact {{ request()->routeIs('contact') ? 'is-active' : '' }}" href="{{ route('contact') }}">Contact</a>
            </div>
          @else
            <div class="site-nav-links ms-lg-4 me-lg-auto">
              @if($isAdminEntreSpace)
                <span class="site-nav-link is-active" aria-current="page">Espace Admin Entreprenariat</span>
              @else
                <span class="site-nav-link is-active" aria-current="page">Espace Administration</span>
              @endif
            </div>
          @endif
        </div>
      </div>
    </nav>
    @if($isAdminEntreSpace)
      <aside class="admin-global-sidebar" aria-label="Menu admin entreprenariat">
        <div class="admin-global-head">
          <span class="admin-global-name mt-1">{{ session('admin_name') ?: 'Admin Entreprenariat' }}</span>
          <span class="admin-global-role">Espace Entreprenariat</span>
        </div>

        <nav class="admin-global-nav">
          <a href="{{ route('admin.entreprenariat.dashboard') }}" class="admin-global-link {{ request()->routeIs('admin.entreprenariat.dashboard') ? 'is-active' : '' }}">
            <span>Tableau de bord</span>
            <small>01</small>
          </a>
          <a href="{{ route('admin.trainings.index') }}" class="admin-global-link {{ request()->routeIs('admin.trainings.*') ? 'is-active' : '' }}">
            <span>Formations</span>
            <small>02</small>
          </a>
          <a href="{{ route('admin.partners.index') }}" class="admin-global-link {{ request()->routeIs('admin.partners.*') ? 'is-active' : '' }}">
            <span>Partenaires</span>
            <small>03</small>
          </a>
          <a href="{{ route('admin.messages.index') }}" class="admin-global-link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">
            <span>Messages</span>
            <small>04</small>
          </a>
          <a href="{{ route('admin.registrations.index') }}" class="admin-global-link {{ request()->routeIs('admin.registrations.*') ? 'is-active' : '' }}">
            <span>Inscriptions</span>
            <small>05</small>
          </a>
        </nav>

        <div class="admin-global-actions">
          <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm admin-pill-btn w-100">Voir le site</a>
          <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button class="btn btn-success btn-sm admin-pill-btn w-100">Quitter l'admin</button>
          </form>
        </div>
      </aside>
    @endif

    <main class="page-content {{ $isAdminSpace ? 'page-content--admin' : '' }} {{ $isAdminEntreSpace ? 'page-content--admin-entre' : '' }}">
      @yield('content')
    </main>

    <footer class="site-footer">
      <div class="footer-shell">
        <div class="container px-3 px-md-4">
          <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-4">
              <div class="footer-brand-card">
                <div class="footer-brand">
                  <img src="/assets/quisolideo-logo.png?v=20261114" alt="Éditions Qui Soli Deo" width="34" height="34">
                  <span>Éditions Qui Soli Deo</span>
                </div>
                <div class="footer-tagline">Formations, mentorat et ressources pour passer de l'idée à l'action.</div>
                <div class="footer-meta">Bénin · Afrique de l'Ouest</div>
              </div>
            </div>

            <div class="col-6 col-lg-3">
              <div class="footer-col-title">Découvrir</div>
              <div class="footer-links">
                <a class="footer-link" href="{{ route('home') }}">Accueil</a>
                <a class="footer-link" href="/about">À propos</a>
                <a class="footer-link" href="{{ route('trainings.index') }}">Formations</a>
                <a class="footer-link" href="{{ route('partners.index') }}">Partenaires</a>
                <a class="footer-link" href="{{ route('contact') }}">Contact</a>
              </div>
            </div>

            <div class="col-12 col-lg-5">
              <div class="footer-col-title">Newsletter</div>
              <div class="footer-newsletter-box footer-newsletter">
                <div class="footer-note">Recevez nos actualités, conseils pratiques et opportunités, 1 à 2 fois par mois.</div>
                <form method="POST" action="{{ route('newsletter.store') }}" class="footer-newsletter-form"
                      toolname="subscribe_newsletter"
                      tooldescription="Inscrire une adresse email à la newsletter des Éditions Qui Soli Deo.">
                  @csrf
                  <div class="footer-newsletter-row">
                    <input type="email" name="newsletter_email" class="form-control" placeholder="Votre adresse email" value="{{ old('newsletter_email') }}" autocomplete="email" required
                           toolparamdescription="Adresse email qui recevra la newsletter.">
                    <button class="btn btn-success" type="submit">Je m'abonne</button>
                  </div>
                  <div class="footer-consent">Vous pouvez vous désabonner à tout moment.</div>
                </form>
                @if(session('newsletter_success'))
                  <div class="small mt-2 text-success-emphasis">{{ session('newsletter_success') }}</div>
                @endif
                @error('newsletter_email')
                  <div class="small mt-2 text-danger">{{ $message }}</div>
                @enderror
              </div>
            </div>
          </div>

          <div class="footer-divider"></div>

          <div class="footer-bottom-row">
            <div class="footer-small">© {{ date('Y') }} Éditions Qui Soli Deo — Tous droits réservés.</div>

            <div class="footer-legal footer-small">
              <a href="{{ route('contact') }}">Contact</a>
              <span aria-hidden="true">·</span>
              <a href="mailto:contact@quisolideo.com">contact@quisolideo.com</a>
              <span aria-hidden="true">·</span>
              <a href="tel:+2290197340020">+229 01 97 34 00 20</a>
              <span aria-hidden="true">·</span>
              <a href="/terms">Mentions légales</a>
              <span aria-hidden="true">·</span>
              <a href="/politique">Politique de confidentialité</a>
            </div>
          </div>
        </div>
      </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap-5.3.0.bundle.min.js') }}" defer></script>

    <script>
      document.addEventListener('DOMContentLoaded', function(){
        const nav = document.querySelector('.site-nav');
        if(nav){
          // Header : ombre discrète dès que la page défile (pas de changement de hauteur).
          const syncNav = () => nav.classList.toggle('scrolled', window.scrollY > 6);
          syncNav();
          window.addEventListener('scroll', syncNav, { passive: true });

          const collapseEl = nav.querySelector('#siteNavbar');
          const toggler = nav.querySelector('.navbar-toggler');
          if (collapseEl && window.bootstrap && window.innerWidth < 992) {
            const collapse = bootstrap.Collapse.getOrCreateInstance(collapseEl, { toggle: false });
            nav.querySelectorAll('a.site-nav-link').forEach((link) => {
              link.addEventListener('click', () => collapse.hide());
            });

            // mobile : fermer le menu avec la touche Échap
            document.addEventListener('keydown', (event) => {
              if (event.key !== 'Escape') return;
              if (window.innerWidth >= 992) return;
              if (collapseEl.classList.contains('show')) collapse.hide();
            });

            // mobile: close menu when clicking outside the opened panel
            document.addEventListener('click', (event) => {
              if (window.innerWidth >= 992) return;
              if (!collapseEl.classList.contains('show')) return;

              const target = event.target;
              const clickedInsideMenu = collapseEl.contains(target);
              const clickedToggler = toggler && toggler.contains(target);
              if (!clickedInsideMenu && !clickedToggler) {
                collapse.hide();
              }
            });
          }
        }

        // reveal training cards with stagger
        const reveals = document.querySelectorAll('.reveal');
        if(reveals.length){
          const io = new IntersectionObserver((entries)=>{
            entries.forEach(entry=>{
              if(entry.isIntersecting){
                const el = entry.target;
                const delay = parseInt(el.getAttribute('data-reveal-delay') || 0, 10);
                setTimeout(()=>el.classList.add('visible'), delay);
                io.unobserve(el);
              }
            });
          },{threshold:.12});
          reveals.forEach((r)=>io.observe(r));
        }
      });
    </script>
    <script>
      // observe training cards
      const io = new IntersectionObserver((entries)=>{entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target)}})},{threshold:.15});
      document.addEventListener('DOMContentLoaded', ()=>document.querySelectorAll('.training-card').forEach(el=>io.observe(el)));
    </script>

    @stack('scripts')
  </body>
</html>
