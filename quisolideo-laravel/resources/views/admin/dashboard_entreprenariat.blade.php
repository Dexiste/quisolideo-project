@extends('layouts.admin')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
@php
    $trainings = (int) ($kpis['trainings'] ?? 0);
    $partners = (int) ($kpis['partners'] ?? 0);
    $messagesUnread = (int) ($kpis['messages_unread'] ?? 0);
    $messagesTotal = (int) ($kpis['messages_total'] ?? 0);
    $messagesToday = (int) ($kpis['messages_today'] ?? 0);
    $registrationsTotal = (int) ($kpis['registrations_total'] ?? 0);
    $registrationsToday = (int) ($kpis['registrations_today'] ?? 0);
    $firstName = \Illuminate\Support\Str::of(session('admin_name') ?: 'Admin')->explode(' ')->first();
    $kpiCards = [
        [
            'label' => 'Messages non lus',
            'value' => $messagesUnread,
            'icon' => 'mail',
            'tone' => $messagesUnread > 0 ? 'dark' : 'green',
            'foot' => $messagesUnread > 0 ? 'À traiter en priorité' : 'Boîte à jour',
            'href' => route('admin.messages.index'),
        ],
        [
            'label' => 'Inscriptions aujourd’hui',
            'value' => $registrationsToday,
            'icon' => 'clipboard',
            'tone' => 'gold',
            'foot' => $registrationsTotal . ' au total',
            'href' => route('admin.registrations.index'),
        ],
        [
            'label' => 'Formations actives',
            'value' => $trainings,
            'icon' => 'book',
            'tone' => 'green',
            'foot' => 'Catalogue en ligne',
            'href' => route('admin.trainings.index'),
        ],
        [
            'label' => 'Partenaires',
            'value' => $partners,
            'icon' => 'users',
            'tone' => 'gold',
            'foot' => 'Réseau visible',
            'href' => route('admin.partners.index'),
        ],
    ];
@endphp

<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Centre de pilotage</p>
        <h1 class="a-title">Tableau de bord</h1>
        <p class="a-sub">Vue d’ensemble des contenus, messages et inscriptions de votre espace.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.messages.index') }}" class="a-btn a-btn--primary">
            <x-admin.icon name="mail" :size="16" />
            Traiter les messages
            @if($messagesUnread > 0)
                <span class="a-badge a-badge--gold">{{ $messagesUnread }}</span>
            @endif
        </a>
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost">
            <x-admin.icon name="external" :size="16" />
            Voir le site
        </a>
    </div>
</div>

<section class="a-hero a-reveal" style="--d:1">
    <div class="a-hero-inner">
        <div>
            <p class="a-eyebrow" style="color:rgba(230,206,147,.82)">Bonjour {{ $firstName }}</p>
            <h1>Votre espace, <em>en un regard.</em></h1>
            <p>Tout ce qui compte aujourd’hui : les demandes à traiter, les nouvelles inscriptions et la vie de vos formations.</p>
            <div class="a-hero-badges">
                <span class="a-hero-badge">
                    <x-admin.icon name="mail" :size="14" />
                    {{ $messagesToday }} message{{ $messagesToday > 1 ? 's' : '' }} aujourd’hui
                </span>
                <span class="a-hero-badge">
                    <x-admin.icon name="clipboard" :size="14" />
                    {{ $registrationsToday }} inscription{{ $registrationsToday > 1 ? 's' : '' }} aujourd’hui
                </span>
                <span class="a-hero-badge">
                    <x-admin.icon name="sparkles" :size="14" />
                    Espace à jour
                </span>
            </div>
        </div>
        <div class="a-hero-side">
            <span class="a-hero-date">
                <x-admin.icon name="calendar" :size="15" />
                {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
            </span>
            <a href="{{ route('admin.messages.index') }}" class="a-hero-cta">
                Ouvrir la boîte
                <x-admin.icon name="arrow-right" :size="15" />
            </a>
        </div>
    </div>
</section>

<div class="a-kpi-grid a-mt">
    @foreach($kpiCards as $index => $card)
        <a href="{{ $card['href'] }}" class="a-kpi a-reveal" style="--d:{{ $index + 2 }}">
            <div class="a-kpi-top">
                <p class="a-kpi-label">{{ $card['label'] }}</p>
                <span class="a-kpi-icon {{ $card['tone'] === 'gold' ? 'a-kpi-icon--gold' : '' }} {{ $card['tone'] === 'dark' ? 'a-kpi-icon--dark' : '' }}">
                    <x-admin.icon :name="$card['icon']" :size="17" />
                </span>
            </div>
            <strong class="a-kpi-value" data-count="{{ $card['value'] }}">{{ $card['value'] }}</strong>
            <span class="a-kpi-foot {{ $card['tone'] === 'dark' ? 'a-kpi-foot--warn' : '' }}">
                <x-admin.icon :name="$card['tone'] === 'dark' ? 'clock' : 'chart'" :size="13" />
                {{ $card['foot'] }}
            </span>
        </a>
    @endforeach
</div>

<div class="a-grid a-grid--dash a-mt">
    <section class="a-card a-card--pad a-reveal" style="--d:6">
        <div class="a-card-head">
            <div>
                <h2 class="a-card-title">
                    <x-admin.icon name="chart" :size="18" />
                    Activité des 7 derniers jours
                </h2>
                <p class="a-card-sub">Messages reçus et inscriptions enregistrées.</p>
            </div>
            <div class="a-chart-legend">
                <span><i class="a-chart-dot a-chart-dot--msg"></i> Messages</span>
                <span><i class="a-chart-dot a-chart-dot--reg"></i> Inscriptions</span>
            </div>
        </div>

        <div class="a-chart" data-chart role="img" aria-label="Graphique de l’activité des sept derniers jours">
            @foreach($chart as $day)
                @php
                    $msgHeight = max(3, round(($day['messages'] / $chartMax) * 100));
                    $regHeight = max(3, round(($day['registrations'] / $chartMax) * 100));
                @endphp
                <div class="a-chart-col">
                    <div class="a-chart-bars">
                        <span class="a-chart-bar a-chart-bar--msg" style="height:{{ $msgHeight }}%" title="{{ $day['messages'] }} message(s) le {{ $day['short'] }}"></span>
                        <span class="a-chart-bar a-chart-bar--reg" style="height:{{ $regHeight }}%" title="{{ $day['registrations'] }} inscription(s) le {{ $day['short'] }}"></span>
                    </div>
                    <span class="a-chart-label">{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <section class="a-card a-card--pad a-reveal" style="--d:7">
        <div class="a-card-head">
            <div>
                <h2 class="a-card-title">
                    <x-admin.icon name="inbox" :size="18" />
                    Derniers messages
                </h2>
                <p class="a-card-sub">{{ $messagesUnread }} non lu{{ $messagesUnread > 1 ? 's' : '' }} sur {{ $messagesTotal }}.</p>
            </div>
            <a href="{{ route('admin.messages.index') }}" class="a-link">
                Tout voir
                <x-admin.icon name="arrow-right" :size="14" />
            </a>
        </div>

        @if($recentMessages->count())
            <div class="a-list">
                @foreach($recentMessages as $message)
                    @php
                        $messageInitials = \Illuminate\Support\Str::of($message->name)->explode(' ')->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                    @endphp
                    <a href="{{ route('admin.messages.show', $message) }}" class="a-list-row">
                        <span class="a-list-avatar">{{ $messageInitials ?: '?' }}</span>
                        <span class="a-list-main">
                            <strong>
                                @if(!$message->read_flag)
                                    <i class="a-unread-dot" aria-label="Non lu"></i>
                                @endif
                                {{ $message->name }}
                            </strong>
                            <span>{{ \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', $message->body_text), 58) }}</span>
                        </span>
                        <span class="a-list-meta">
                            {{ $message->created_at?->locale('fr')->diffForHumans(short: true) }}
                            @if($message->replies_count)
                                <span class="a-badge a-badge--green d-block mt-1">Répondu</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="a-empty">
                <span class="a-empty-icon"><x-admin.icon name="mail-open" :size="22" /></span>
                <strong>Aucun message pour le moment</strong>
                <p>Les demandes envoyées depuis le formulaire de contact apparaîtront ici.</p>
            </div>
        @endif
    </section>
</div>

<div class="a-grid a-grid--dash a-mt">
    <section class="a-card a-card--pad a-reveal" style="--d:8">
        <div class="a-card-head">
            <div>
                <h2 class="a-card-title">
                    <x-admin.icon name="clipboard" :size="18" />
                    Dernières inscriptions
                </h2>
                <p class="a-card-sub">Candidatures reçues depuis les fiches formations.</p>
            </div>
            <a href="{{ route('admin.registrations.index') }}" class="a-link">
                Tout voir
                <x-admin.icon name="arrow-right" :size="14" />
            </a>
        </div>

        @if($recentRegistrations->count())
            <div class="a-list">
                @foreach($recentRegistrations as $registration)
                    @php
                        $regInitials = mb_strtoupper(mb_substr($registration->first_name, 0, 1) . mb_substr($registration->last_name, 0, 1));
                    @endphp
                    <a href="{{ route('admin.registrations.show', $registration) }}" class="a-list-row">
                        <span class="a-list-avatar a-list-avatar--gold">{{ $regInitials ?: '?' }}</span>
                        <span class="a-list-main">
                            <strong>{{ $registration->first_name }} {{ $registration->last_name }}</strong>
                            <span>{{ $registration->training?->title ?? 'Formation supprimée' }}</span>
                        </span>
                        <span class="a-list-meta">{{ $registration->created_at?->locale('fr')->diffForHumans(short: true) }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="a-empty">
                <span class="a-empty-icon"><x-admin.icon name="clipboard" :size="22" /></span>
                <strong>Aucune inscription récente</strong>
                <p>Les demandes d’inscription aux formations s’afficheront ici.</p>
            </div>
        @endif
    </section>

    <section class="a-card a-card--pad a-reveal" style="--d:9">
        <div class="a-card-head">
            <div>
                <h2 class="a-card-title">
                    <x-admin.icon name="sparkles" :size="18" />
                    Actions rapides
                </h2>
                <p class="a-card-sub">Accédez directement à l’essentiel.</p>
            </div>
        </div>

        <div class="a-stack" style="gap:.5rem">
            <a href="{{ route('admin.messages.index') }}" class="a-list-row">
                <span class="a-list-avatar"><x-admin.icon name="mail" :size="17" /></span>
                <span class="a-list-main">
                    <strong>Répondre aux messages</strong>
                    <span>{{ $messagesUnread }} en attente de lecture</span>
                </span>
                <x-admin.icon name="arrow-right" :size="15" style="color:var(--a-muted)" />
            </a>
            <a href="{{ route('admin.trainings.create') }}" class="a-list-row">
                <span class="a-list-avatar a-list-avatar--gold"><x-admin.icon name="plus" :size="17" /></span>
                <span class="a-list-main">
                    <strong>Créer une formation</strong>
                    <span>Ajouter un nouveau parcours</span>
                </span>
                <x-admin.icon name="arrow-right" :size="15" style="color:var(--a-muted)" />
            </a>
            <a href="{{ route('admin.partners.create') }}" class="a-list-row">
                <span class="a-list-avatar"><x-admin.icon name="users" :size="17" /></span>
                <span class="a-list-main">
                    <strong>Ajouter un partenaire</strong>
                    <span>Enrichir le réseau visible</span>
                </span>
                <x-admin.icon name="arrow-right" :size="15" style="color:var(--a-muted)" />
            </a>
        </div>
    </section>
</div>
@endsection
