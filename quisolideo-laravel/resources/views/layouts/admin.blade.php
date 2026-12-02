<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>@yield('title', 'Administration') — Éditions Qui Soli Deo</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('assets/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#082d17">
    <link rel="preload" href="{{ asset('assets/fonts/source-serif-4-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('assets/fonts/inter-latin-var.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            font-family:"Inter";font-style:normal;font-weight:400 900;font-display:swap;
            src:url("{{ asset('assets/fonts/inter-latin-var.woff2') }}") format("woff2");
            unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
        }
        @font-face{
            font-family:"Inter";font-style:normal;font-weight:400 900;font-display:swap;
            src:url("{{ asset('assets/fonts/inter-latin-ext-var.woff2') }}") format("woff2");
            unicode-range:U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
        }

        :root{
            --a-green:#1f8f4a;
            --a-green-deep:#0b4a27;
            --a-green-dark:#082d17;
            --a-ink:#15251b;
            --a-muted:#63756a;
            --a-cream:#f6f2e8;
            --a-cream-deep:#ece5d4;
            --a-gold:#c9a24d;
            --a-gold-soft:#e6ce93;
            --a-line:rgba(15,93,42,.11);
            --a-card:#fffdf9;
            --a-shadow:0 18px 50px rgba(15,42,26,.08);
            --a-shadow-soft:0 8px 24px rgba(15,42,26,.06);
            --a-sidebar:278px;
            --a-radius:20px;
        }
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        html,body{max-width:100%;overflow-x:hidden}
        body.a-body{
            margin:0;
            min-height:100vh;
            font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
            color:var(--a-ink);
            background:
                radial-gradient(900px 500px at 85% -10%, rgba(201,162,77,.12), transparent 60%),
                radial-gradient(700px 480px at -10% 30%, rgba(31,143,74,.08), transparent 60%),
                var(--a-cream);
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }
        body.a-body::before{
            content:"";
            position:fixed;inset:0;z-index:0;pointer-events:none;opacity:.32;
            background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='140'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.9' numOctaves='2'/%3E%3C/filter%3E%3Crect width='140' height='140' filter='url(%23n)' opacity='.16'/%3E%3C/svg%3E");
        }
        h1,h2,h3,h4,.a-serif{font-family:"Source Serif 4",Georgia,serif;letter-spacing:-.015em}
        a{text-decoration:none}
        button{font-family:inherit}
        ::selection{background:rgba(201,162,77,.32)}

        /* Shell */
        .a-shell{position:relative;z-index:1;min-height:100vh}
        .a-sidebar{
            position:fixed;inset:0 auto 0 0;z-index:60;
            width:var(--a-sidebar);
            display:flex;flex-direction:column;
            padding:1.35rem 1.05rem 1.1rem;
            color:#f3eddc;
            background:
                radial-gradient(480px 260px at 110% 0%, rgba(201,162,77,.18), transparent 60%),
                radial-gradient(420px 300px at -30% 100%, rgba(31,143,74,.28), transparent 65%),
                linear-gradient(165deg,#0a3a20 0%,#072d17 55%,#051f10 100%);
            border-right:1px solid rgba(230,206,147,.16);
            box-shadow:26px 0 70px rgba(6,28,15,.18);
        }
        .a-sidebar::after{
            content:"";position:absolute;inset:0;pointer-events:none;border-radius:0;
            background:linear-gradient(180deg,rgba(255,255,255,.04),transparent 22%);
        }
        .a-brand{display:flex;align-items:center;gap:.78rem;padding:.15rem .35rem 1.35rem;position:relative;z-index:1}
        .a-brand-mark{
            width:50px;height:50px;flex:0 0 auto;border-radius:15px;padding:5px;
            display:inline-flex;align-items:center;justify-content:center;
            background:linear-gradient(150deg,#0c4426,#041b0d);
            border:1px solid rgba(230,206,147,.5);
            box-shadow:0 12px 28px rgba(0,0,0,.34),inset 0 1px 0 rgba(255,255,255,.1);
        }
        .a-brand-mark img{width:100%;height:100%;object-fit:contain}
        .a-brand-text{min-width:0}
        .a-brand-text strong{
            display:block;font-family:"Source Serif 4",Georgia,serif;
            font-size:1.02rem;font-weight:700;letter-spacing:.01em;color:#fbf6e9;line-height:1.15;
        }
        .a-brand-text span{
            display:inline-flex;margin-top:.28rem;padding:.14rem .48rem;border-radius:999px;
            font-size:.6rem;font-weight:800;letter-spacing:.16em;text-transform:uppercase;
            color:var(--a-gold-soft);border:1px solid rgba(230,206,147,.28);
            background:rgba(230,206,147,.08);
        }
        .a-nav{position:relative;z-index:1;display:flex;flex-direction:column;gap:.16rem;flex:1;overflow-y:auto;scrollbar-width:thin}
        .a-nav::-webkit-scrollbar{width:4px}
        .a-nav::-webkit-scrollbar-thumb{background:rgba(230,206,147,.25);border-radius:99px}
        .a-nav-label{
            margin:1.1rem .7rem .42rem;font-size:.6rem;font-weight:800;
            letter-spacing:.2em;text-transform:uppercase;color:rgba(230,206,147,.62);
        }
        .a-nav-label:first-child{margin-top:.2rem}
        .a-nav-link{
            position:relative;display:flex;align-items:center;gap:.72rem;
            padding:.62rem .7rem;border-radius:12px;
            color:rgba(244,238,222,.78);font-size:.855rem;font-weight:650;
            border:1px solid transparent;
            transition:background .22s ease,color .22s ease,border-color .22s ease,transform .22s ease;
        }
        .a-nav-link svg{opacity:.8;flex:0 0 auto;transition:opacity .2s ease,transform .25s ease}
        .a-nav-link:hover{color:#fff8e8;background:rgba(255,255,255,.055);transform:translateX(2px)}
        .a-nav-link:hover svg{opacity:1;transform:scale(1.06)}
        .a-nav-link.is-active{
            color:#fff8e7;
            background:linear-gradient(90deg,rgba(230,206,147,.2),rgba(230,206,147,.05));
            border-color:rgba(230,206,147,.22);
            box-shadow:inset 0 1px 0 rgba(255,255,255,.06);
        }
        .a-nav-link.is-active::before{
            content:"";position:absolute;left:-.15rem;top:22%;bottom:22%;width:3px;border-radius:99px;
            background:linear-gradient(180deg,var(--a-gold-soft),var(--a-gold));
            box-shadow:0 0 14px rgba(230,206,147,.7);
        }
        .a-nav-link.is-active svg{opacity:1;color:var(--a-gold-soft)}
        .a-nav-count{
            margin-left:auto;min-width:22px;height:22px;padding:0 .4rem;
            display:inline-flex;align-items:center;justify-content:center;
            border-radius:999px;background:var(--a-gold);color:#17240f;
            font-size:.68rem;font-weight:900;line-height:1;
            box-shadow:0 4px 14px rgba(201,162,77,.35);
        }
        .a-nav-link.is-active .a-nav-count{background:#f4e4b8;color:#0b3a20}
        .a-sidebar-footer{position:relative;z-index:1;padding-top:.9rem;margin-top:.6rem;border-top:1px solid rgba(230,206,147,.14)}
        .a-side-link{
            display:flex;align-items:center;justify-content:space-between;gap:.6rem;
            padding:.55rem .65rem;border-radius:11px;color:rgba(244,238,222,.72);
            font-size:.78rem;font-weight:650;transition:background .2s ease,color .2s ease;
        }
        .a-side-link:hover{background:rgba(255,255,255,.055);color:#fff6e2}
        .a-side-user{display:flex;align-items:center;gap:.62rem;padding:.75rem .55rem .55rem;margin-top:.35rem}
        .a-avatar{
            width:38px;height:38px;flex:0 0 auto;border-radius:50%;
            display:inline-flex;align-items:center;justify-content:center;
            font-size:.72rem;font-weight:900;letter-spacing:.04em;color:#142a0d;
            background:linear-gradient(145deg,#f1dfae,#c9a24d);
            border:1px solid rgba(255,255,255,.5);
            box-shadow:0 8px 20px rgba(0,0,0,.28);
        }
        .a-avatar--sm{width:34px;height:34px;font-size:.66rem}
        .a-side-user-meta{min-width:0;line-height:1.2}
        .a-side-user-meta strong{display:block;font-size:.8rem;font-weight:750;color:#f8f2e2;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .a-side-user-meta span{display:block;font-size:.64rem;color:rgba(230,206,147,.66);margin-top:.18rem}
        .a-logout{
            display:flex;align-items:center;gap:.5rem;width:100%;
            padding:.5rem .65rem;margin-top:.15rem;border:0;border-radius:10px;
            background:transparent;color:rgba(244,238,222,.55);font-size:.74rem;font-weight:650;
            transition:background .2s ease,color .2s ease;
        }
        .a-logout:hover{background:rgba(255,120,100,.12);color:#ffd9cf}

        .a-overlay{
            position:fixed;inset:0;z-index:55;background:rgba(5,22,12,.55);
            opacity:0;visibility:hidden;transition:opacity .3s ease,visibility .3s ease;
            backdrop-filter:blur(2px);
        }
        .a-main{margin-left:var(--a-sidebar);min-height:100vh;display:flex;flex-direction:column}
        .a-topbar{
            position:sticky;top:0;z-index:40;
            display:flex;align-items:center;gap:1rem;
            padding:.8rem clamp(1rem,2.4vw,2rem);
            background:rgba(246,242,232,.82);
            border-bottom:1px solid rgba(15,93,42,.09);
            backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);
        }
        .a-menu-btn{
            display:none;width:40px;height:40px;flex:0 0 auto;border-radius:12px;
            align-items:center;justify-content:center;
            border:1px solid var(--a-line);background:#fffdf8;color:var(--a-green-deep);
            box-shadow:var(--a-shadow-soft);
        }
        .a-crumb{min-width:0;line-height:1.15}
        .a-crumb small{
            display:block;font-size:.62rem;font-weight:800;letter-spacing:.16em;
            text-transform:uppercase;color:rgba(15,93,42,.55);margin-bottom:.16rem;
        }
        .a-crumb strong{
            display:block;font-family:"Source Serif 4",Georgia,serif;
            font-size:1.06rem;font-weight:700;color:var(--a-green-dark);
            white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
        }
        .a-top-actions{display:flex;align-items:center;gap:.55rem;margin-left:auto}
        .a-date{
            display:inline-flex;align-items:center;gap:.45rem;padding:.42rem .72rem;border-radius:999px;
            border:1px solid var(--a-line);background:rgba(255,253,248,.72);
            font-size:.72rem;font-weight:650;color:var(--a-muted);white-space:nowrap;
        }
        .a-date svg{color:var(--a-green)}
        .a-top-icon{
            position:relative;width:40px;height:40px;border-radius:12px;
            display:inline-flex;align-items:center;justify-content:center;
            border:1px solid var(--a-line);background:#fffdf8;color:var(--a-green-deep);
            transition:transform .2s ease,box-shadow .2s ease,background .2s ease;
        }
        .a-top-icon:hover{transform:translateY(-1px);box-shadow:var(--a-shadow-soft);background:#fff;color:var(--a-green)}
        .a-top-icon .a-dot{
            position:absolute;top:8px;right:8px;width:8px;height:8px;border-radius:50%;
            background:#d9534f;border:2px solid #fffdf8;
        }
        .a-user-menu{position:relative}
        .a-user-btn{
            display:inline-flex;align-items:center;gap:.55rem;padding:.3rem .45rem .3rem .3rem;
            border:1px solid var(--a-line);border-radius:999px;background:#fffdf8;
            color:var(--a-green-dark);transition:box-shadow .2s ease,transform .2s ease;
        }
        .a-user-btn:hover{box-shadow:var(--a-shadow-soft);transform:translateY(-1px)}
        .a-user-btn .a-user-name{font-size:.74rem;font-weight:750;max-width:120px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .a-user-drop{
            position:absolute;right:0;top:calc(100% + .5rem);min-width:210px;z-index:50;
            padding:.45rem;border-radius:16px;border:1px solid var(--a-line);
            background:#fffdf9;box-shadow:0 22px 60px rgba(9,35,20,.18);
            opacity:0;visibility:hidden;transform:translateY(-6px) scale(.98);
            transform-origin:top right;transition:opacity .2s ease,transform .2s ease,visibility .2s ease;
        }
        .a-user-menu.is-open .a-user-drop{opacity:1;visibility:visible;transform:translateY(0) scale(1)}
        .a-user-drop a,.a-user-drop button{
            display:flex;align-items:center;gap:.55rem;width:100%;padding:.5rem .6rem;
            border:0;border-radius:10px;background:transparent;color:var(--a-ink);
            font-size:.78rem;font-weight:650;text-align:left;
        }
        .a-user-drop a:hover,.a-user-drop button:hover{background:rgba(31,143,74,.08);color:var(--a-green-deep)}
        .a-user-drop hr{margin:.35rem .3rem;border-color:var(--a-line);opacity:1}

        .a-content{
            width:100%;max-width:1280px;margin:0 auto;
            padding:clamp(1rem,2.6vw,2.1rem) clamp(1rem,2.6vw,2.1rem) 2rem;
            flex:1 0 auto;
        }
        .a-footer{
            display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap;
            max-width:1280px;width:100%;margin:0 auto;
            padding:1rem clamp(1rem,2.6vw,2.1rem) 1.6rem;
            font-size:.7rem;color:rgba(99,117,106,.8);
        }
        .a-footer strong{color:var(--a-green-deep);font-weight:750}

        /* Page head */
        .a-page-head{
            display:flex;align-items:flex-end;justify-content:space-between;gap:1rem;flex-wrap:wrap;
            margin-bottom:1.15rem;
        }
        .a-eyebrow{
            display:inline-flex;align-items:center;gap:.42rem;margin:0 0 .38rem;
            font-size:.64rem;font-weight:850;letter-spacing:.19em;text-transform:uppercase;
            color:rgba(15,93,42,.62);
        }
        .a-eyebrow::before{content:"";width:18px;height:1.5px;background:var(--a-gold);border-radius:99px}
        .a-title{
            margin:0;font-size:clamp(1.55rem,2.6vw,2.15rem);line-height:1.08;
            font-weight:700;color:var(--a-green-dark);
        }
        .a-sub{margin:.38rem 0 0;color:var(--a-muted);font-size:.86rem;line-height:1.55;max-width:70ch}
        .a-head-actions{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap}

        /* Buttons */
        .a-btn{
            display:inline-flex;align-items:center;justify-content:center;gap:.46rem;
            padding:.56rem .9rem;border-radius:11px;border:1px solid transparent;
            font-size:.78rem;font-weight:750;line-height:1.2;cursor:pointer;
            transition:transform .18s ease,box-shadow .18s ease,background .18s ease,color .18s ease,border-color .18s ease;
            white-space:nowrap;
        }
        .a-btn:active{transform:translateY(1px) scale(.995)}
        .a-btn svg{flex:0 0 auto}
        .a-btn--primary{
            color:#fff;background:linear-gradient(135deg,#1f8f4a,#0f5d2a);
            box-shadow:0 10px 24px rgba(15,93,42,.22),inset 0 1px 0 rgba(255,255,255,.18);
        }
        .a-btn--primary:hover{transform:translateY(-1px);box-shadow:0 14px 30px rgba(15,93,42,.28);color:#fff}
        .a-btn--gold{
            color:#1d2b11;background:linear-gradient(135deg,#f0dfae,#c9a24d);
            box-shadow:0 10px 24px rgba(201,162,77,.28),inset 0 1px 0 rgba(255,255,255,.4);
        }
        .a-btn--gold:hover{transform:translateY(-1px);color:#16240d;box-shadow:0 14px 30px rgba(201,162,77,.36)}
        .a-btn--ghost{
            color:var(--a-green-deep);background:#fffdf8;border-color:var(--a-line);
            box-shadow:0 4px 14px rgba(15,42,26,.04);
        }
        .a-btn--ghost:hover{transform:translateY(-1px);border-color:rgba(31,143,74,.28);color:var(--a-green);box-shadow:var(--a-shadow-soft)}
        .a-btn--soft{
            color:var(--a-green-deep);background:rgba(31,143,74,.08);border-color:rgba(31,143,74,.14);
        }
        .a-btn--soft:hover{background:rgba(31,143,74,.14);color:var(--a-green-deep)}
        .a-btn--danger{
            color:#a33a30;background:rgba(211,83,76,.08);border-color:rgba(211,83,76,.16);
        }
        .a-btn--danger:hover{background:rgba(211,83,76,.15);color:#8d2c24}
        .a-btn--sm{padding:.4rem .68rem;font-size:.72rem;border-radius:9px}
        .a-btn--icon{width:38px;height:38px;padding:0;border-radius:10px}
        .a-btn--block{width:100%}
        .a-btn.is-loading{pointer-events:none;opacity:.75}
        .a-btn.is-loading::after{
            content:"";width:13px;height:13px;margin-left:.1rem;border-radius:50%;
            border:2px solid currentColor;border-right-color:transparent;
            animation:aSpin .7s linear infinite;
        }

        /* Cards */
        .a-card{
            position:relative;border-radius:var(--a-radius);
            background:var(--a-card);border:1px solid var(--a-line);
            box-shadow:var(--a-shadow);
        }
        .a-card--pad{padding:clamp(1rem,2vw,1.5rem)}
        .a-card-head{
            display:flex;align-items:center;justify-content:space-between;gap:.8rem;flex-wrap:wrap;
            margin-bottom:.95rem;
        }
        .a-card-title{
            margin:0;font-size:1.02rem;font-weight:700;color:var(--a-green-dark);
            display:flex;align-items:center;gap:.5rem;
        }
        .a-card-title svg{color:var(--a-gold)}
        .a-card-sub{margin:.2rem 0 0;font-size:.74rem;color:var(--a-muted)}
        .a-link{
            display:inline-flex;align-items:center;gap:.32rem;font-size:.74rem;font-weight:750;
            color:var(--a-green);transition:gap .2s ease,color .2s ease;
        }
        .a-link:hover{gap:.5rem;color:var(--a-green-deep)}

        /* Hero */
        .a-hero{
            position:relative;overflow:hidden;border-radius:26px;padding:clamp(1.25rem,3vw,2.1rem);
            color:#f8f3e4;
            background:
                radial-gradient(700px 320px at 105% -20%,rgba(201,162,77,.32),transparent 62%),
                radial-gradient(520px 360px at -10% 120%,rgba(31,143,74,.45),transparent 65%),
                linear-gradient(135deg,#0b4424 0%,#072d17 58%,#051f10 100%);
            border:1px solid rgba(230,206,147,.2);
            box-shadow:0 26px 70px rgba(8,40,22,.28),inset 0 1px 0 rgba(255,255,255,.08);
        }
        .a-hero::before,.a-hero::after{
            content:"";position:absolute;border-radius:50%;pointer-events:none;
            border:1px solid rgba(230,206,147,.18);
        }
        .a-hero::before{width:320px;height:320px;right:-90px;top:-140px;animation:aFloat 11s ease-in-out infinite}
        .a-hero::after{width:190px;height:190px;right:40px;bottom:-110px;background:radial-gradient(circle,rgba(201,162,77,.18),transparent 65%);animation:aFloat 9s ease-in-out infinite reverse}
        .a-hero-inner{position:relative;z-index:1;display:flex;align-items:flex-end;justify-content:space-between;gap:1.5rem;flex-wrap:wrap}
        .a-hero h1{
            margin:0;font-size:clamp(1.7rem,3.4vw,2.6rem);line-height:1.06;font-weight:700;color:#fdf9ee;
        }
        .a-hero h1 em{font-style:italic;color:var(--a-gold-soft)}
        .a-hero p{margin:.55rem 0 0;color:rgba(248,243,228,.74);font-size:.86rem;line-height:1.6;max-width:62ch}
        .a-hero-badges{display:flex;gap:.45rem;flex-wrap:wrap;margin-top:1rem}
        .a-hero-badge{
            display:inline-flex;align-items:center;gap:.4rem;padding:.38rem .68rem;border-radius:999px;
            font-size:.68rem;font-weight:700;color:#f4ead2;
            background:rgba(255,255,255,.07);border:1px solid rgba(230,206,147,.24);
        }
        .a-hero-badge svg{color:var(--a-gold-soft)}
        .a-hero-side{display:flex;flex-direction:column;align-items:flex-end;gap:.6rem}
        .a-hero-date{
            display:inline-flex;align-items:center;gap:.5rem;padding:.5rem .8rem;border-radius:12px;
            font-size:.72rem;font-weight:650;color:rgba(248,243,228,.86);
            background:rgba(255,255,255,.06);border:1px solid rgba(230,206,147,.2);
            backdrop-filter:blur(4px);
        }
        .a-hero-cta{
            display:inline-flex;align-items:center;gap:.5rem;padding:.6rem .95rem;border-radius:12px;
            font-size:.76rem;font-weight:800;color:#1c2a10;
            background:linear-gradient(135deg,#f3e2b2,#c9a24d);
            box-shadow:0 14px 30px rgba(0,0,0,.22);
            transition:transform .2s ease,box-shadow .2s ease;
        }
        .a-hero-cta:hover{transform:translateY(-2px);color:#16240d;box-shadow:0 18px 38px rgba(0,0,0,.28)}

        /* KPIs */
        .a-kpi-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:.85rem}
        .a-kpi{
            position:relative;overflow:hidden;padding:1rem 1.05rem;border-radius:18px;
            background:var(--a-card);border:1px solid var(--a-line);box-shadow:var(--a-shadow-soft);
            transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease;
        }
        .a-kpi:hover{transform:translateY(-3px);box-shadow:var(--a-shadow);border-color:rgba(31,143,74,.2)}
        .a-kpi::after{
            content:"";position:absolute;right:-26px;top:-26px;width:90px;height:90px;border-radius:50%;
            background:radial-gradient(circle,rgba(31,143,74,.1),transparent 68%);
            transition:transform .3s ease;
        }
        .a-kpi:hover::after{transform:scale(1.25)}
        .a-kpi-top{display:flex;align-items:center;justify-content:space-between;gap:.5rem}
        .a-kpi-label{margin:0;font-size:.7rem;font-weight:750;letter-spacing:.03em;color:var(--a-muted)}
        .a-kpi-icon{
            width:36px;height:36px;border-radius:11px;display:inline-flex;align-items:center;justify-content:center;
            color:var(--a-green-deep);background:rgba(31,143,74,.09);border:1px solid rgba(31,143,74,.12);
        }
        .a-kpi-icon--gold{color:#8a6a1f;background:rgba(201,162,77,.13);border-color:rgba(201,162,77,.2)}
        .a-kpi-icon--dark{color:#f4ead2;background:linear-gradient(145deg,#0f5d2a,#0a3a20);border-color:rgba(15,93,42,.2)}
        .a-kpi-value{
            display:block;margin-top:.5rem;font-family:"Source Serif 4",Georgia,serif;
            font-size:1.85rem;line-height:1;font-weight:700;color:var(--a-green-dark);
        }
        .a-kpi-foot{display:flex;align-items:center;gap:.35rem;margin-top:.4rem;font-size:.67rem;font-weight:650;color:var(--a-muted)}
        .a-kpi-foot strong{color:var(--a-green);font-weight:800}
        .a-kpi-foot--warn strong{color:#b07a24}

        /* Layout columns */
        .a-grid{display:grid;gap:.95rem}
        .a-grid--dash{grid-template-columns:minmax(0,1.55fr) minmax(0,1fr)}
        .a-grid--side{grid-template-columns:minmax(0,1.6fr) minmax(280px,.9fr)}
        .a-stack{display:grid;gap:.95rem}
        .a-mt{margin-top:1rem}

        /* Chart */
        .a-chart{display:flex;align-items:flex-end;gap:.55rem;height:190px;padding:.4rem .15rem 0}
        .a-chart-col{flex:1;display:flex;flex-direction:column;align-items:center;gap:.4rem;min-width:0}
        .a-chart-bars{display:flex;align-items:flex-end;justify-content:center;gap:3px;width:100%;height:150px}
        .a-chart-bar{
            width:min(16px,38%);border-radius:6px 6px 3px 3px;min-height:3px;
            transform:scaleY(.02);transform-origin:bottom;transition:transform .7s cubic-bezier(.22,1,.36,1),opacity .3s ease;
        }
        .a-chart-bar--msg{background:linear-gradient(180deg,#2fa75b,#0f5d2a);box-shadow:0 4px 10px rgba(15,93,42,.18)}
        .a-chart-bar--reg{background:linear-gradient(180deg,#ecd59b,#c9a24d);box-shadow:0 4px 10px rgba(201,162,77,.2)}
        .a-chart.is-ready .a-chart-bar{transform:scaleY(1)}
        .a-chart-label{font-size:.62rem;font-weight:700;color:var(--a-muted);white-space:nowrap}
        .a-chart-legend{display:flex;gap:.9rem;flex-wrap:wrap;font-size:.68rem;font-weight:650;color:var(--a-muted)}
        .a-chart-legend span{display:inline-flex;align-items:center;gap:.35rem}
        .a-chart-dot{width:8px;height:8px;border-radius:3px;display:inline-block}
        .a-chart-dot--msg{background:#1f8f4a}
        .a-chart-dot--reg{background:#c9a24d}

        /* Lists */
        .a-list{display:grid;gap:.55rem}
        .a-list-row{
            display:flex;align-items:center;gap:.7rem;padding:.68rem .7rem;border-radius:13px;
            border:1px solid transparent;background:rgba(255,255,255,.5);
            transition:background .2s ease,border-color .2s ease,transform .2s ease;
        }
        .a-list-row:hover{background:#fff;border-color:var(--a-line);transform:translateX(2px)}
        .a-list-avatar{
            width:38px;height:38px;flex:0 0 auto;border-radius:11px;display:inline-flex;
            align-items:center;justify-content:center;font-size:.68rem;font-weight:900;
            color:var(--a-green-deep);background:linear-gradient(145deg,#eef5ee,#dcebdd);
            border:1px solid rgba(31,143,74,.12);
        }
        .a-list-avatar--gold{color:#7d5c14;background:linear-gradient(145deg,#faf1d8,#efdfb6);border-color:rgba(201,162,77,.22)}
        .a-list-main{min-width:0;flex:1}
        .a-list-main strong{display:block;font-size:.79rem;font-weight:750;color:var(--a-ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .a-list-main span{display:block;margin-top:.12rem;font-size:.69rem;color:var(--a-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .a-list-meta{flex:0 0 auto;text-align:right;font-size:.64rem;font-weight:650;color:var(--a-muted)}
        .a-unread-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#d9534f;margin-right:.3rem;box-shadow:0 0 0 3px rgba(217,83,79,.12);animation:aPulse 2.2s ease-in-out infinite}

        /* Forms */
        .a-field{display:grid;gap:.34rem}
        .a-label{font-size:.72rem;font-weight:750;color:var(--a-green-deep);letter-spacing:.01em}
        .a-hint{font-size:.68rem;color:var(--a-muted);line-height:1.45}
        .a-input,.a-select,.a-textarea{
            width:100%;padding:.58rem .72rem;border-radius:11px;
            border:1px solid rgba(15,93,42,.16);background:#fffefb;color:var(--a-ink);
            font-size:.8rem;line-height:1.45;outline:none;
            transition:border-color .2s ease,box-shadow .2s ease,background .2s ease;
        }
        .a-textarea{min-height:120px;resize:vertical}
        .a-input:focus,.a-select:focus,.a-textarea:focus{
            border-color:rgba(31,143,74,.55);background:#fff;
            box-shadow:0 0 0 4px rgba(31,143,74,.1);
        }
        .a-input::placeholder,.a-textarea::placeholder{color:#9aa99f}
        .a-form-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.85rem}
        .a-form-grid--3{grid-template-columns:repeat(3,minmax(0,1fr))}
        .a-form-actions{display:flex;align-items:center;gap:.55rem;flex-wrap:wrap;padding-top:.35rem}
        .a-error{font-size:.68rem;font-weight:650;color:#a33a30}
        .a-section-label{
            display:flex;align-items:center;gap:.55rem;margin:0 0 .75rem;
            font-size:.72rem;font-weight:850;letter-spacing:.12em;text-transform:uppercase;color:rgba(15,93,42,.62);
        }
        .a-section-label::after{content:"";flex:1;height:1px;background:var(--a-line)}
        .a-file{
            display:flex;align-items:center;gap:.7rem;padding:.7rem;border-radius:12px;
            border:1.5px dashed rgba(31,143,74,.28);background:rgba(31,143,74,.035);
            transition:border-color .2s ease,background .2s ease;
        }
        .a-file:hover{border-color:rgba(31,143,74,.5);background:rgba(31,143,74,.06)}
        .a-file input[type=file]{width:100%;font-size:.74rem;color:var(--a-muted)}
        .a-file input[type=file]::file-selector-button{
            margin-right:.6rem;padding:.35rem .65rem;border:0;border-radius:8px;
            background:var(--a-green-deep);color:#fff;font-size:.7rem;font-weight:700;cursor:pointer;
        }
        .a-preview{max-width:240px;max-height:150px;object-fit:cover;border-radius:12px;border:1px solid var(--a-line);background:#fff}
        .a-preview--contain{object-fit:contain}
        .a-thumbs{display:flex;flex-wrap:wrap;gap:.45rem}
        .a-thumbs img{width:84px;height:64px;object-fit:cover;border-radius:9px;border:1px solid var(--a-line)}

        /* Filters */
        .a-filter{
            display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;
            padding:.6rem;border-radius:15px;background:rgba(255,253,248,.7);
            border:1px solid var(--a-line);box-shadow:0 6px 18px rgba(15,42,26,.03);
        }
        .a-filter .a-search{position:relative;flex:1;min-width:200px;max-width:360px}
        .a-filter .a-search svg{position:absolute;left:.7rem;top:50%;transform:translateY(-50%);color:var(--a-muted)}
        .a-filter .a-search .a-input{padding-left:2.1rem}
        .a-filter .a-select{max-width:210px}
        .a-filter-actions{display:flex;gap:.4rem;margin-left:auto}

        /* Table-ish cards */
        .a-cards{display:grid;gap:.7rem}
        .a-item{
            display:flex;align-items:center;gap:.85rem;padding:.8rem .9rem;border-radius:16px;
            background:var(--a-card);border:1px solid var(--a-line);box-shadow:0 6px 18px rgba(15,42,26,.04);
            transition:transform .22s ease,box-shadow .22s ease,border-color .22s ease;
        }
        .a-item:hover{transform:translateY(-2px);box-shadow:var(--a-shadow);border-color:rgba(31,143,74,.18)}
        .a-item-main{min-width:0;flex:1}
        .a-item-title{margin:0;font-size:.88rem;font-weight:750;color:var(--a-green-dark);display:flex;align-items:center;gap:.4rem;flex-wrap:wrap}
        .a-item-text{margin:.2rem 0 0;font-size:.74rem;color:var(--a-muted);line-height:1.5}
        .a-item-actions{display:flex;align-items:center;gap:.35rem;flex-wrap:wrap;flex:0 0 auto}
        .a-cover{
            width:58px;height:58px;flex:0 0 auto;border-radius:13px;background-size:cover;background-position:center;
            border:1px solid var(--a-line);background-color:var(--a-cream-deep);
        }
        .a-cover--empty{display:flex;align-items:center;justify-content:center;color:rgba(15,93,42,.35);background:linear-gradient(145deg,#f2eee2,#e6ddc8)}

        /* Badges */
        .a-badge{
            display:inline-flex;align-items:center;gap:.3rem;padding:.2rem .52rem;border-radius:999px;
            font-size:.62rem;font-weight:800;letter-spacing:.02em;line-height:1.4;
        }
        .a-badge--green{color:#0f5d2a;background:rgba(31,143,74,.1);border:1px solid rgba(31,143,74,.16)}
        .a-badge--gold{color:#7d5c14;background:rgba(201,162,77,.14);border:1px solid rgba(201,162,77,.24)}
        .a-badge--red{color:#a33a30;background:rgba(211,83,76,.09);border:1px solid rgba(211,83,76,.16)}
        .a-badge--muted{color:var(--a-muted);background:rgba(99,117,106,.08);border:1px solid rgba(99,117,106,.12)}
        .a-badge--dark{color:#f4ead2;background:rgba(8,45,23,.9);border:1px solid rgba(8,45,23,.9)}

        /* Empty state */
        .a-empty{
            display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.55rem;
            padding:2.4rem 1rem;border-radius:18px;text-align:center;
            border:1.5px dashed rgba(31,143,74,.2);background:rgba(255,253,248,.55);
        }
        .a-empty-icon{
            width:52px;height:52px;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;
            color:var(--a-green);background:rgba(31,143,74,.08);border:1px solid rgba(31,143,74,.12);
        }
        .a-empty strong{font-size:.88rem;color:var(--a-green-dark)}
        .a-empty p{margin:0;font-size:.74rem;color:var(--a-muted);max-width:46ch}

        /* Toast */
        .a-toasts{position:fixed;right:1rem;bottom:1rem;z-index:120;display:grid;gap:.5rem;max-width:min(380px,calc(100vw - 2rem))}
        .a-toast{
            display:flex;align-items:flex-start;gap:.6rem;padding:.75rem .85rem;border-radius:14px;
            background:#fffdf8;border:1px solid var(--a-line);box-shadow:0 22px 60px rgba(9,35,20,.2);
            animation:aToastIn .45s cubic-bezier(.22,1,.36,1) both;
        }
        .a-toast.is-out{animation:aToastOut .35s ease both}
        .a-toast-icon{
            width:30px;height:30px;flex:0 0 auto;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;
            color:#0f5d2a;background:rgba(31,143,74,.1);
        }
        .a-toast--error .a-toast-icon{color:#a33a30;background:rgba(211,83,76,.1)}
        .a-toast p{margin:0;font-size:.76rem;font-weight:600;color:var(--a-ink);line-height:1.45;padding-top:.16rem}
        .a-toast button{
            margin-left:auto;border:0;background:transparent;color:var(--a-muted);
            width:24px;height:24px;border-radius:6px;display:inline-flex;align-items:center;justify-content:center;
        }
        .a-toast button:hover{background:rgba(15,93,42,.08);color:var(--a-green-deep)}

        /* Message thread */
        .a-thread{display:grid;gap:.85rem}
        .a-msg{
            display:grid;grid-template-columns:42px minmax(0,1fr);gap:.75rem;
        }
        .a-msg-avatar{
            width:42px;height:42px;border-radius:13px;display:inline-flex;align-items:center;justify-content:center;
            font-size:.7rem;font-weight:900;color:var(--a-green-deep);
            background:linear-gradient(145deg,#eef5ee,#dcebdd);border:1px solid rgba(31,143,74,.14);
        }
        .a-msg-avatar--admin{color:#7d5c14;background:linear-gradient(145deg,#faf1d8,#efdfb6);border-color:rgba(201,162,77,.24)}
        .a-bubble{
            padding:.9rem 1rem;border-radius:4px 16px 16px 16px;
            background:#fffefb;border:1px solid var(--a-line);box-shadow:0 8px 22px rgba(15,42,26,.04);
        }
        .a-bubble--admin{border-radius:16px 4px 16px 16px;background:linear-gradient(180deg,rgba(31,143,74,.06),rgba(255,253,248,.9))}
        .a-bubble-head{display:flex;align-items:center;gap:.5rem;flex-wrap:wrap;margin-bottom:.35rem}
        .a-bubble-head strong{font-size:.78rem;font-weight:800;color:var(--a-green-dark)}
        .a-bubble-head time{font-size:.65rem;color:var(--a-muted)}
        .a-bubble-body{font-size:.82rem;line-height:1.7;color:#2a3a2f;white-space:pre-wrap;word-break:break-word}
        .a-bubble-subject{margin:0 0 .45rem;font-size:.68rem;font-weight:750;color:#7d5c14;letter-spacing:.02em}
        .a-quote{
            margin-top:.65rem;padding:.6rem .7rem;border-left:3px solid var(--a-gold);
            border-radius:0 10px 10px 0;background:rgba(201,162,77,.07);
            font-size:.72rem;line-height:1.55;color:var(--a-muted);white-space:pre-wrap;
        }
        .a-composer{display:grid;gap:.65rem}
        .a-composer .a-textarea{min-height:170px}
        .a-meta-list{display:grid;gap:.62rem}
        .a-meta{display:flex;align-items:flex-start;gap:.55rem;font-size:.76rem;color:var(--a-ink);line-height:1.45}
        .a-meta svg{color:var(--a-gold);flex:0 0 auto;margin-top:.1rem}
        .a-meta span{display:block;font-size:.62rem;font-weight:750;letter-spacing:.1em;text-transform:uppercase;color:var(--a-muted);margin-bottom:.1rem}
        .a-meta a{color:var(--a-green-deep);font-weight:650;word-break:break-word}
        .a-meta a:hover{color:var(--a-green)}

        /* Data grid */
        .a-data{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:.8rem}
        .a-data > div{padding:.65rem .7rem;border-radius:11px;background:rgba(31,143,74,.035);border:1px solid rgba(31,143,74,.07)}
        .a-data span{display:block;font-size:.6rem;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:var(--a-muted);margin-bottom:.16rem}
        .a-data strong{display:block;font-size:.8rem;font-weight:700;color:var(--a-ink);line-height:1.45;word-break:break-word}

        /* Motion */
        @keyframes aRise{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
        @keyframes aFloat{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(-10px,12px,0)}}
        @keyframes aPulse{0%,100%{opacity:1;box-shadow:0 0 0 3px rgba(217,83,79,.12)}50%{opacity:.55;box-shadow:0 0 0 5px rgba(217,83,79,.05)}}
        @keyframes aToastIn{from{opacity:0;transform:translateY(14px) scale(.97)}to{opacity:1;transform:none}}
        @keyframes aToastOut{to{opacity:0;transform:translateY(10px) scale(.98)}}
        @keyframes aSpin{to{transform:rotate(360deg)}}
        .a-reveal{animation:aRise .6s cubic-bezier(.22,1,.36,1) both;animation-delay:calc(var(--d,0) * 60ms)}
        .a-reveal.is-in{animation:aRise .6s cubic-bezier(.22,1,.36,1) both;animation-delay:calc(var(--d,0) * 60ms)}
        @media (prefers-reduced-motion:reduce){
            *,*::before,*::after{animation-duration:.001ms!important;animation-iteration-count:1!important;transition-duration:.001ms!important;scroll-behavior:auto!important}
        }

        /* Responsive */
        @media (max-width:1180px){
            .a-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
            .a-grid--dash,.a-grid--side{grid-template-columns:minmax(0,1fr)}
            .a-hero-side{align-items:flex-start}
        }
        @media (max-width:1023.98px){
            .a-sidebar{transform:translateX(-104%);transition:transform .32s cubic-bezier(.22,1,.36,1)}
            .a-main{margin-left:0}
            .a-menu-btn{display:inline-flex}
            body.a-sidebar-open .a-sidebar{transform:translateX(0)}
            body.a-sidebar-open .a-overlay{opacity:1;visibility:visible}
            body.a-sidebar-open{overflow:hidden}
        }
        @media (max-width:767.98px){
            .a-content{padding-top:1rem}
            .a-date{display:none}
            .a-user-btn .a-user-name{display:none}
            .a-user-btn{padding:.25rem}
            .a-page-head{align-items:flex-start}
            .a-head-actions{width:100%}
            .a-head-actions .a-btn{flex:1 1 auto}
            .a-form-grid,.a-form-grid--3{grid-template-columns:minmax(0,1fr)}
            .a-data{grid-template-columns:minmax(0,1fr)}
            .a-item{flex-wrap:wrap}
            .a-item-actions{width:100%;justify-content:flex-start;padding-left:.1rem}
            .a-chart{height:170px}
            .a-chart-bars{height:130px}
            .a-chart-label{font-size:.56rem}
            .a-filter .a-search{max-width:none}
            .a-filter .a-select{max-width:none;flex:1 1 160px}
            .a-filter-actions{width:100%;margin-left:0}
            .a-filter-actions .a-btn{flex:1}
            .a-hero-inner{align-items:flex-start}
            .a-hero-side{flex-direction:row;flex-wrap:wrap;align-items:center}
        }
        @media (max-width:575.98px){
            .a-kpi-grid{grid-template-columns:minmax(0,1fr)}
            .a-title{font-size:1.5rem}
            .a-hero{padding:1.1rem}
            .a-card--pad{padding:.9rem}
            .a-topbar{padding:.65rem .8rem;gap:.6rem}
            .a-content{padding-left:.8rem;padding-right:.8rem}
            .a-toasts{left:.7rem;right:.7rem;max-width:none}
            .a-msg{grid-template-columns:minmax(0,1fr)}
            .a-msg-avatar{display:none}
            .a-list-meta{display:none}
        }
    </style>
    @stack('styles')
</head>
<body class="a-body">
@php
    $adminName = session('admin_name') ?: 'Admin Entreprenariat';
    $adminInitials = collect(preg_split('/\s+/', trim($adminName)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
    $adminUnread = \App\Models\ContactMessage::where('read_flag', false)->count();
@endphp

<div class="a-shell">
    <aside class="a-sidebar" id="adminSidebar" aria-label="Navigation administration">
        <div class="a-brand">
            <span class="a-brand-mark">
                <img src="/assets/quisolideo-logo.png?v=20261114" alt="" width="50" height="50">
            </span>
            <span class="a-brand-text">
                <strong>Qui Soli Deo</strong>
                <span>Administration</span>
            </span>
        </div>

        <nav class="a-nav">
            <p class="a-nav-label">Pilotage</p>
            <a href="{{ route('admin.entreprenariat.dashboard') }}" class="a-nav-link {{ request()->routeIs('admin.entreprenariat.dashboard') ? 'is-active' : '' }}">
                <x-admin.icon name="grid" :size="18" />
                <span>Tableau de bord</span>
            </a>
            <a href="{{ route('admin.messages.index') }}" class="a-nav-link {{ request()->routeIs('admin.messages.*') ? 'is-active' : '' }}">
                <x-admin.icon name="mail" :size="18" />
                <span>Messages</span>
                @if($adminUnread > 0)
                    <span class="a-nav-count">{{ $adminUnread }}</span>
                @endif
            </a>

            <p class="a-nav-label">Contenus</p>
            <a href="{{ route('admin.trainings.index') }}" class="a-nav-link {{ request()->routeIs('admin.trainings.*') ? 'is-active' : '' }}">
                <x-admin.icon name="book" :size="18" />
                <span>Formations</span>
            </a>
            <a href="{{ route('admin.partners.index') }}" class="a-nav-link {{ request()->routeIs('admin.partners.*') ? 'is-active' : '' }}">
                <x-admin.icon name="users" :size="18" />
                <span>Partenaires</span>
            </a>

            <p class="a-nav-label">Vie du site</p>
            <a href="{{ route('admin.registrations.index') }}" class="a-nav-link {{ request()->routeIs('admin.registrations.*') ? 'is-active' : '' }}">
                <x-admin.icon name="clipboard" :size="18" />
                <span>Inscriptions</span>
            </a>
        </nav>

        <div class="a-sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="a-side-link">
                <span>Voir le site public</span>
                <x-admin.icon name="external" :size="15" />
            </a>

            <div class="a-side-user">
                <span class="a-avatar">{{ $adminInitials ?: 'AD' }}</span>
                <span class="a-side-user-meta">
                    <strong>{{ $adminName }}</strong>
                    <span>Espace Entreprenariat</span>
                </span>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="a-logout">
                    <x-admin.icon name="logout" :size="15" />
                    <span>Quitter l'administration</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="a-overlay" data-sidebar-close></div>

    <div class="a-main">
        <header class="a-topbar">
            <button type="button" class="a-menu-btn" data-sidebar-toggle aria-label="Ouvrir le menu" aria-controls="adminSidebar" aria-expanded="false">
                <x-admin.icon name="menu" :size="20" />
            </button>

            <div class="a-crumb">
                <small>Administration</small>
                <strong>@yield('page-title', 'Tableau de bord')</strong>
            </div>

            <div class="a-top-actions">
                <span class="a-date">
                    <x-admin.icon name="calendar" :size="14" />
                    {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
                </span>

                <a href="{{ route('admin.messages.index') }}" class="a-top-icon" title="Messages" aria-label="Messages">
                    <x-admin.icon name="mail" :size="18" />
                    @if($adminUnread > 0)
                        <span class="a-dot" aria-hidden="true"></span>
                    @endif
                </a>

                <div class="a-user-menu" data-user-menu>
                    <button type="button" class="a-user-btn" data-user-toggle aria-haspopup="true" aria-expanded="false">
                        <span class="a-avatar a-avatar--sm">{{ $adminInitials ?: 'AD' }}</span>
                        <span class="a-user-name">{{ $adminName }}</span>
                        <x-admin.icon name="chevron-down" :size="14" />
                    </button>
                    <div class="a-user-drop" role="menu">
                        <a href="{{ route('admin.entreprenariat.dashboard') }}" role="menuitem">
                            <x-admin.icon name="grid" :size="15" />
                            Tableau de bord
                        </a>
                        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" role="menuitem">
                            <x-admin.icon name="external" :size="15" />
                            Voir le site public
                        </a>
                        <hr>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" role="menuitem">
                                <x-admin.icon name="logout" :size="15" />
                                Se déconnecter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="a-content">
            @yield('content')
        </main>

        <footer class="a-footer">
            <span>© {{ date('Y') }} <strong>Éditions Qui Soli Deo</strong> — Espace privé.</span>
            <span>Interface d'administration · Accès réservé</span>
        </footer>
    </div>
</div>

@if(session('success') || session('error'))
    <div class="a-toasts" aria-live="polite">
        <div class="a-toast {{ session('error') ? 'a-toast--error' : '' }}" data-toast>
            <span class="a-toast-icon">
                <x-admin.icon :name="session('error') ? 'alert' : 'check'" :size="16" />
            </span>
            <p>{{ session('error') ?: session('success') }}</p>
            <button type="button" aria-label="Fermer" data-toast-close>
                <x-admin.icon name="close" :size="14" />
            </button>
        </div>
    </div>
@endif

<script>
    (function () {
        const body = document.body;
        const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
        const sidebarClosers = document.querySelectorAll('[data-sidebar-close]');

        function closeSidebar() {
            body.classList.remove('a-sidebar-open');
            if (sidebarToggle) sidebarToggle.setAttribute('aria-expanded', 'false');
        }

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function () {
                const open = body.classList.toggle('a-sidebar-open');
                sidebarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        }

        sidebarClosers.forEach(function (el) {
            el.addEventListener('click', closeSidebar);
        });

        window.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeSidebar();
        });

        document.querySelectorAll('.a-nav-link').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 1024) closeSidebar();
            });
        });

        document.querySelectorAll('[data-user-menu]').forEach(function (menu) {
            const toggle = menu.querySelector('[data-user-toggle]');
            if (!toggle) return;

            toggle.addEventListener('click', function (event) {
                event.stopPropagation();
                const open = menu.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            });

            document.addEventListener('click', function (event) {
                if (!menu.contains(event.target)) {
                    menu.classList.remove('is-open');
                    toggle.setAttribute('aria-expanded', 'false');
                }
            });
        });

        document.querySelectorAll('[data-toast]').forEach(function (toast) {
            const close = toast.querySelector('[data-toast-close]');
            const dismiss = function () {
                toast.classList.add('is-out');
                window.setTimeout(function () { toast.remove(); }, 380);
            };

            if (close) close.addEventListener('click', dismiss);
            window.setTimeout(dismiss, 6000);
        });

        document.querySelectorAll('[data-confirm]').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!window.confirm(form.getAttribute('data-confirm'))) {
                    event.preventDefault();
                }
            });
        });

        document.querySelectorAll('[data-loading]').forEach(function (form) {
            form.addEventListener('submit', function () {
                const button = form.querySelector('button[type="submit"]');
                if (button && !button.classList.contains('is-loading')) {
                    button.classList.add('is-loading');
                }
            });
        });

        document.querySelectorAll('[data-count]').forEach(function (el) {
            const target = parseInt(el.getAttribute('data-count'), 10) || 0;
            const duration = 900;
            const start = performance.now();

            function tick(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.round(target * eased).toLocaleString('fr-FR');
                if (progress < 1) requestAnimationFrame(tick);
            }

            requestAnimationFrame(tick);
        });

        const chart = document.querySelector('[data-chart]');
        if (chart) {
            requestAnimationFrame(function () {
                chart.classList.add('is-ready');
            });
        }

        document.querySelectorAll('.a-reveal').forEach(function (el, index) {
            if (!el.style.getPropertyValue('--d')) {
                el.style.setProperty('--d', index);
            }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
