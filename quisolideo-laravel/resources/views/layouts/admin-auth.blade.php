<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <title>Connexion — Administration | Éditions Qui Soli Deo</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/favicon-32.png') }}">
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
            --green:#1f8f4a;--green-deep:#0b4a27;--green-dark:#082d17;
            --cream:#f6f2e8;--gold:#c9a24d;--gold-soft:#e6ce93;
            --ink:#15251b;--muted:#63756a;
        }
        *{box-sizing:border-box}
        html,body{min-height:100%}
        body{
            margin:0;font-family:Inter,system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
            color:var(--ink);background:var(--cream);
            -webkit-font-smoothing:antialiased;
        }
        .login-shell{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.02fr) minmax(0,.98fr)}
        .login-visual{
            position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;
            padding:clamp(1.5rem,4vw,3.2rem);
            color:#f7f1e1;
            background:
                radial-gradient(720px 420px at 100% -10%,rgba(201,162,77,.28),transparent 62%),
                radial-gradient(620px 460px at -10% 110%,rgba(31,143,74,.4),transparent 65%),
                linear-gradient(160deg,#0b4424 0%,#072d17 58%,#041a0c 100%);
        }
        .login-visual::before{
            content:"";position:absolute;width:480px;height:480px;border-radius:50%;
            right:-180px;top:-190px;border:1px solid rgba(230,206,147,.18);
            animation:float 13s ease-in-out infinite;
        }
        .login-visual::after{
            content:"";position:absolute;width:320px;height:320px;border-radius:50%;
            left:-140px;bottom:-150px;border:1px solid rgba(230,206,147,.14);
            background:radial-gradient(circle,rgba(201,162,77,.12),transparent 65%);
            animation:float 10s ease-in-out infinite reverse;
        }
        .login-brand{position:relative;z-index:1;display:flex;align-items:center;gap:.8rem}
        .login-brand-mark{
            width:56px;height:56px;border-radius:16px;padding:6px;display:inline-flex;
            align-items:center;justify-content:center;
            background:linear-gradient(150deg,#0c4426,#041b0d);
            border:1px solid rgba(230,206,147,.5);
            box-shadow:0 14px 34px rgba(0,0,0,.35),inset 0 1px 0 rgba(255,255,255,.1);
        }
        .login-brand-mark img{width:100%;height:100%;object-fit:contain}
        .login-brand-text strong{
            display:block;font-family:"Source Serif 4",Georgia,serif;font-size:1.14rem;
            font-weight:700;color:#fbf6e9;line-height:1.15;
        }
        .login-brand-text span{
            display:inline-flex;margin-top:.32rem;padding:.14rem .5rem;border-radius:999px;
            font-size:.58rem;font-weight:800;letter-spacing:.18em;text-transform:uppercase;
            color:var(--gold-soft);border:1px solid rgba(230,206,147,.28);
            background:rgba(230,206,147,.08);
        }
        .login-quote{position:relative;z-index:1;max-width:34rem;margin:2rem 0}
        .login-quote .eyebrow{
            display:inline-flex;align-items:center;gap:.45rem;margin-bottom:1rem;
            font-size:.62rem;font-weight:850;letter-spacing:.22em;text-transform:uppercase;
            color:rgba(230,206,147,.75);
        }
        .login-quote .eyebrow::before{content:"";width:22px;height:1.5px;background:var(--gold)}
        .login-quote h1{
            margin:0;font-family:"Source Serif 4",Georgia,serif;
            font-size:clamp(1.9rem,3.6vw,3.15rem);line-height:1.08;font-weight:700;color:#fdf9ee;
        }
        .login-quote h1 em{font-style:italic;color:var(--gold-soft)}
        .login-quote p{margin:1rem 0 0;font-size:.88rem;line-height:1.7;color:rgba(247,241,225,.68);max-width:44ch}
        .login-quote .rule{width:64px;height:2px;margin-top:1.4rem;background:linear-gradient(90deg,var(--gold),transparent);border-radius:99px}
        .login-visual-foot{
            position:relative;z-index:1;display:flex;align-items:center;justify-content:space-between;
            gap:1rem;flex-wrap:wrap;font-size:.66rem;color:rgba(247,241,225,.45);
        }
        .login-visual-foot a{color:rgba(230,206,147,.8);font-weight:700;transition:color .2s ease}
        .login-visual-foot a:hover{color:var(--gold-soft)}

        .login-panel{
            position:relative;display:flex;align-items:center;justify-content:center;
            padding:clamp(1.25rem,4vw,3rem);
            background:
                radial-gradient(600px 340px at 100% 0%,rgba(201,162,77,.1),transparent 60%),
                radial-gradient(520px 380px at 0% 100%,rgba(31,143,74,.06),transparent 60%),
                var(--cream);
        }
        .login-card{
            width:100%;max-width:420px;padding:clamp(1.35rem,3vw,2.2rem);
            border-radius:24px;background:#fffdf9;border:1px solid rgba(15,93,42,.1);
            box-shadow:0 30px 80px rgba(9,35,20,.12);
            animation:cardIn .7s cubic-bezier(.22,1,.36,1) both;
        }
        .login-card .kicker{
            display:inline-flex;align-items:center;gap:.45rem;margin:0 0 .45rem;
            font-size:.62rem;font-weight:850;letter-spacing:.2em;text-transform:uppercase;
            color:rgba(15,93,42,.6);
        }
        .login-card .kicker::before{content:"";width:18px;height:1.5px;background:var(--gold);border-radius:99px}
        .login-card h2{
            margin:0;font-family:"Source Serif 4",Georgia,serif;font-size:1.75rem;line-height:1.1;
            font-weight:700;color:var(--green-dark);
        }
        .login-card .lead{margin:.45rem 0 1.35rem;font-size:.8rem;line-height:1.55;color:var(--muted)}
        .field{display:grid;gap:.34rem;margin-bottom:.85rem}
        .field label{font-size:.72rem;font-weight:750;color:var(--green-deep)}
        .field-control{position:relative}
        .field-control > svg{
            position:absolute;left:.78rem;top:50%;transform:translateY(-50%);
            color:rgba(15,93,42,.5);pointer-events:none;
        }
        .field-control input{
            width:100%;padding:.68rem .85rem .68rem 2.35rem;border-radius:12px;
            border:1px solid rgba(15,93,42,.16);background:#fffefb;color:var(--ink);
            font-size:.84rem;outline:none;transition:border-color .2s ease,box-shadow .2s ease,background .2s ease;
        }
        .field-control input:focus{
            border-color:rgba(31,143,74,.55);background:#fff;box-shadow:0 0 0 4px rgba(31,143,74,.1);
        }
        .field-control input::placeholder{color:#9aa99f}
        .field-control--password input{padding-right:2.9rem}
        .toggle-pass{
            position:absolute;right:.42rem;top:50%;transform:translateY(-50%);
            width:32px;height:32px;border:0;border-radius:8px;background:transparent;
            color:var(--muted);display:inline-flex;align-items:center;justify-content:center;
        }
        .toggle-pass:hover{background:rgba(15,93,42,.07);color:var(--green-deep)}
        .login-error{
            display:flex;align-items:flex-start;gap:.5rem;padding:.6rem .7rem;margin-bottom:1rem;
            border-radius:11px;background:rgba(211,83,76,.08);border:1px solid rgba(211,83,76,.18);
            font-size:.74rem;font-weight:600;color:#9c352c;line-height:1.45;
        }
        .login-error svg{flex:0 0 auto;margin-top:.05rem}
        .login-submit{
            position:relative;display:inline-flex;align-items:center;justify-content:center;gap:.5rem;
            width:100%;padding:.72rem 1rem;margin-top:.35rem;border:0;border-radius:12px;
            font-size:.82rem;font-weight:800;color:#fff;cursor:pointer;
            background:linear-gradient(135deg,#1f8f4a,#0f5d2a);
            box-shadow:0 14px 30px rgba(15,93,42,.24),inset 0 1px 0 rgba(255,255,255,.18);
            transition:transform .2s ease,box-shadow .2s ease;
        }
        .login-submit:hover{transform:translateY(-1px);box-shadow:0 18px 38px rgba(15,93,42,.3)}
        .login-submit:active{transform:translateY(1px)}
        .login-help{
            display:flex;align-items:center;justify-content:space-between;gap:.75rem;flex-wrap:wrap;
            margin-top:1.2rem;padding-top:1rem;border-top:1px solid rgba(15,93,42,.09);
            font-size:.68rem;color:var(--muted);
        }
        .login-help a{display:inline-flex;align-items:center;gap:.32rem;font-weight:750;color:var(--green-deep)}
        .login-help a:hover{color:var(--green)}
        .login-badge{
            display:inline-flex;align-items:center;gap:.4rem;margin-top:1rem;padding:.38rem .62rem;
            border-radius:999px;background:rgba(31,143,74,.07);border:1px solid rgba(31,143,74,.12);
            font-size:.63rem;font-weight:700;color:rgba(15,93,42,.7);
        }
        .login-badge svg{color:var(--green)}
        @keyframes cardIn{from{opacity:0;transform:translateY(22px) scale(.985)}to{opacity:1;transform:none}}
        @keyframes float{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(-14px,16px,0)}}
        @media (prefers-reduced-motion:reduce){
            *,*::before,*::after{animation-duration:.001ms!important;transition-duration:.001ms!important}
        }
        @media (max-width:899.98px){
            .login-shell{grid-template-columns:minmax(0,1fr)}
            .login-visual{padding:1.1rem 1.25rem;min-height:auto}
            .login-visual::before,.login-visual::after{display:none}
            .login-quote,.login-visual-foot{display:none}
            .login-panel{padding:1.25rem .9rem 2.5rem;align-items:flex-start}
            .login-card{max-width:460px;margin-top:1rem}
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <aside class="login-visual">
            <div class="login-brand">
                <span class="login-brand-mark">
                    <img src="/assets/quisolideo-logo.png?v=20261114" alt="" width="56" height="56">
                </span>
                <span class="login-brand-text">
                    <strong>Éditions Qui Soli Deo</strong>
                    <span>Espace privé</span>
                </span>
            </div>

            <div class="login-quote">
                <span class="eyebrow">Administration</span>
                <h1>Nous sommes la référence pour le <em>programme EDBA</em>.</h1>
                <p>Un espace de pilotage pensé pour gérer les formations, les partenaires, les inscriptions et les échanges avec vos visiteurs.</p>
                <div class="rule"></div>
            </div>

            <div class="login-visual-foot">
                <span>© {{ date('Y') }} Éditions Qui Soli Deo</span>
                <a href="{{ route('home') }}">Retour au site public →</a>
            </div>
        </aside>

        <main class="login-panel">
            <section class="login-card" aria-labelledby="login-title">
                <p class="kicker">Authentification</p>
                <h2 id="login-title">{{ $spaceTitle ?? 'Admin — Entreprenariat' }}</h2>
                <p class="lead">Connectez-vous pour retrouver votre tableau de bord.</p>

                @if($errors->any())
                    <div class="login-error" role="alert">
                        <x-admin.icon name="alert" :size="16" />
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route($postRouteName ?? 'admin.entreprenariat.login.post') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Adresse email</label>
                        <div class="field-control">
                            <x-admin.icon name="at" :size="17" />
                            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="admin@quisolideo.com" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="field">
                        <label for="password">Mot de passe</label>
                        <div class="field-control field-control--password">
                            <x-admin.icon name="lock" :size="17" />
                            <input id="password" type="password" name="password" placeholder="Votre mot de passe" required autocomplete="current-password">
                            <button type="button" class="toggle-pass" data-toggle-password aria-label="Afficher le mot de passe" aria-pressed="false">
                                <x-admin.icon name="eye" :size="17" />
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="login-submit">
                        <x-admin.icon name="shield" :size="17" />
                        Accéder à l'administration
                    </button>
                </form>

                <div class="login-help">
                    <span>Accès strictement réservé.</span>
                    <a href="{{ route('home') }}">
                        <x-admin.icon name="arrow-left" :size="14" />
                        Retour au site
                    </a>
                </div>

                <span class="login-badge">
                    <x-admin.icon name="lock" :size="13" />
                    Connexion sécurisée
                </span>
            </section>
        </main>
    </div>

    <script>
        (function () {
            const toggle = document.querySelector('[data-toggle-password]');
            const input = document.getElementById('password');

            if (!toggle || !input) return;

            toggle.addEventListener('click', function () {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                toggle.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
                toggle.setAttribute('aria-pressed', isPassword ? 'true' : 'false');
            });
        })();
    </script>
</body>
</html>
