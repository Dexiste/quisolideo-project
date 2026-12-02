@extends('layouts.admin')

@section('title', 'Messages')
@section('page-title', 'Messages')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Boîte de réception</p>
        <h1 class="a-title">Messages</h1>
        <p class="a-sub">Les demandes reçues via le formulaire de contact. Répondez directement depuis cet espace.</p>
    </div>
    <div class="a-head-actions">
        <span class="a-badge a-badge--{{ $unreadCount > 0 ? 'red' : 'green' }}">
            <x-admin.icon name="mail" :size="13" />
            {{ $unreadCount }} non lu{{ $unreadCount > 1 ? 's' : '' }}
        </span>
        <span class="a-badge a-badge--muted">
            <x-admin.icon name="reply" :size="13" />
            {{ $repliedCount }} répondu{{ $repliedCount > 1 ? 's' : '' }}
        </span>
    </div>
</div>

<form method="GET" class="a-filter a-reveal" style="--d:1" role="search">
    <div class="a-search">
        <x-admin.icon name="search" :size="16" />
        <input type="search" name="q" class="a-input" value="{{ request('q') }}" placeholder="Nom, email, contenu…">
    </div>

    <select name="read" class="a-select" aria-label="Filtrer par lecture">
        <option value="">Tous les statuts</option>
        <option value="no" {{ request('read') === 'no' ? 'selected' : '' }}>Non lus</option>
        <option value="yes" {{ request('read') === 'yes' ? 'selected' : '' }}>Lus</option>
    </select>

    <select name="reply" class="a-select" aria-label="Filtrer par réponse">
        <option value="">Toutes les réponses</option>
        <option value="yes" {{ request('reply') === 'yes' ? 'selected' : '' }}>Répondus</option>
        <option value="no" {{ request('reply') === 'no' ? 'selected' : '' }}>Sans réponse</option>
    </select>

    <div class="a-filter-actions">
        <button type="submit" class="a-btn a-btn--primary a-btn--sm">
            <x-admin.icon name="filter" :size="14" />
            Filtrer
        </button>
        @if(request()->hasAny(['q', 'read', 'reply']))
            <a href="{{ route('admin.messages.index') }}" class="a-btn a-btn--ghost a-btn--sm">
                <x-admin.icon name="close" :size="14" />
                Réinitialiser
            </a>
        @endif
    </div>
</form>

@if($messages->count())
    <div class="a-cards a-mt">
        @foreach($messages as $index => $message)
            @php
                $initials = \Illuminate\Support\Str::of($message->name)->explode(' ')->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
                $snippet = \Illuminate\Support\Str::limit(preg_replace('/\s+/', ' ', trim($message->body_text)), 150);
            @endphp
            <article class="a-item a-reveal" style="--d:{{ $index + 2 }}">
                <span class="a-list-avatar" style="width:46px;height:46px;border-radius:14px">{{ $initials ?: '?' }}</span>

                <div class="a-item-main">
                    <h2 class="a-item-title">
                        @if(!$message->read_flag)
                            <i class="a-unread-dot" aria-label="Non lu"></i>
                        @endif
                        {{ $message->name }}
                        @if(!$message->read_flag)
                            <span class="a-badge a-badge--red">Nouveau</span>
                        @elseif($message->replies_count)
                            <span class="a-badge a-badge--green">Répondu</span>
                        @else
                            <span class="a-badge a-badge--muted">Lu</span>
                        @endif
                    </h2>
                    <p class="a-item-text">{{ $message->email }}</p>
                    @if($message->subject_line)
                        <p class="a-item-text" style="font-weight:700;color:var(--a-green-deep)">Objet : {{ $message->subject_line }}</p>
                    @endif
                    <p class="a-item-text">{{ $snippet }}</p>
                    <p class="a-item-text" style="font-size:.67rem;color:rgba(99,117,106,.8);margin-top:.25rem">
                        <x-admin.icon name="clock" :size="12" style="vertical-align:-2px;margin-right:.2rem" />
                        {{ $message->created_at?->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                    </p>
                </div>

                <div class="a-item-actions">
                    <a href="{{ route('admin.messages.show', $message) }}" class="a-btn a-btn--primary a-btn--sm">
                        <x-admin.icon name="eye" :size="14" />
                        Ouvrir
                    </a>
                    <form action="{{ route('admin.messages.toggleRead', $message) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="a-btn a-btn--ghost a-btn--icon" title="{{ $message->read_flag ? 'Marquer non lu' : 'Marquer lu' }}" aria-label="{{ $message->read_flag ? 'Marquer non lu' : 'Marquer lu' }}">
                            <x-admin.icon :name="$message->read_flag ? 'mail' : 'check'" :size="15" />
                        </button>
                    </form>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Supprimer ce message ?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="a-btn a-btn--danger a-btn--icon" title="Supprimer" aria-label="Supprimer le message">
                            <x-admin.icon name="trash" :size="15" />
                        </button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@else
    <div class="a-empty a-mt a-reveal" style="--d:2">
        <span class="a-empty-icon"><x-admin.icon name="mail-open" :size="24" /></span>
        <strong>Aucun message {{ request()->hasAny(['q', 'read', 'reply']) ? 'ne correspond à ces filtres' : 'pour le moment' }}</strong>
        <p>{{ request()->hasAny(['q', 'read', 'reply']) ? 'Modifiez vos critères de recherche pour retrouver une demande.' : 'Les messages envoyés depuis le formulaire de contact apparaîtront ici, et une notification arrivera dans la boîte contact@quisolideo.com.' }}</p>
        @if(request()->hasAny(['q', 'read', 'reply']))
            <a href="{{ route('admin.messages.index') }}" class="a-btn a-btn--ghost a-btn--sm">Voir tous les messages</a>
        @endif
    </div>
@endif
@endsection
