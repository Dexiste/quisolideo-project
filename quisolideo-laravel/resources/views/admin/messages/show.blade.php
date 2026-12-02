@extends('layouts.admin')

@section('title', 'Message de ' . $message->name)
@section('page-title', 'Message')

@section('content')
@php
    $initials = \Illuminate\Support\Str::of($message->name)->explode(' ')->filter()->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    $subjectLine = null;
    if (preg_match('/^Objet\s*:\s*(.+)$/mu', $message->message, $matches)) {
        $subjectLine = trim($matches[1]);
    }
    $defaultSubject = 'Re: ' . ($subjectLine ?: 'Votre message — Éditions Qui Soli Deo');
@endphp

<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Message contact</p>
        <h1 class="a-title">{{ $message->name }}</h1>
        <p class="a-sub">
            {{ $message->email }} · reçu le {{ $message->created_at?->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
        </p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.messages.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
        <form action="{{ route('admin.messages.toggleRead', $message) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="a-btn a-btn--soft">
                <x-admin.icon :name="$message->read_flag ? 'mail' : 'check'" :size="15" />
                {{ $message->read_flag ? 'Marquer non lu' : 'Marquer lu' }}
            </button>
        </form>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" data-confirm="Supprimer ce message et ses réponses ?">
            @csrf
            @method('DELETE')
            <button type="submit" class="a-btn a-btn--danger">
                <x-admin.icon name="trash" :size="15" />
                Supprimer
            </button>
        </form>
    </div>
</div>

<div class="a-grid a-grid--side">
    <div class="a-stack">
        <section class="a-card a-card--pad a-reveal" style="--d:1">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="inbox" :size="18" />
                        Conversation
                    </h2>
                    <p class="a-card-sub">{{ $message->replies->count() }} réponse{{ $message->replies->count() > 1 ? 's' : '' }} envoyée{{ $message->replies->count() > 1 ? 's' : '' }} depuis l’administration.</p>
                </div>
                <span class="a-badge a-badge--{{ $message->read_flag ? 'green' : 'red' }}">
                    {{ $message->read_flag ? 'Lu' : 'Non lu' }}
                </span>
            </div>

            <div class="a-thread">
                <article class="a-msg">
                    <span class="a-msg-avatar">{{ $initials ?: '?' }}</span>
                    <div class="a-bubble">
                        <div class="a-bubble-head">
                            <strong>{{ $message->name }}</strong>
                            <span class="a-badge a-badge--muted">Visiteur</span>
                            <time datetime="{{ $message->created_at?->toIso8601String() }}">{{ $message->created_at?->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}</time>
                        </div>
                        @if($subjectLine)
                            <p class="a-bubble-subject">Objet : {{ $subjectLine }}</p>
                        @endif
                        <div class="a-bubble-body">{{ $message->message }}</div>
                    </div>
                </article>

                @foreach($message->replies as $reply)
                    <article class="a-msg">
                        <span class="a-msg-avatar a-msg-avatar--admin">{{ $initials ?: 'AD' }}</span>
                        <div class="a-bubble a-bubble--admin">
                            <div class="a-bubble-head">
                                <strong>Vous — Éditions Qui Soli Deo</strong>
                                <span class="a-badge a-badge--gold">Réponse envoyée</span>
                                <time datetime="{{ $reply->sent_at?->toIso8601String() }}">{{ $reply->sent_at?->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}</time>
                            </div>
                            <p class="a-bubble-subject">Objet : {{ $reply->subject }}</p>
                            <div class="a-bubble-body">{{ $reply->body }}</div>
                            <div class="a-quote">Envoyé à {{ $reply->to_email }} · archivé dans la boîte contact@quisolideo.com</div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="reply" :size="18" />
                        Répondre à {{ $message->name }}
                    </h2>
                    <p class="a-card-sub">La réponse part depuis contact@quisolideo.com et une copie est conservée dans la boîte Hostinger.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="login-error" role="alert" style="margin-bottom:1rem">
                    <x-admin.icon name="alert" :size="16" />
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.messages.reply', $message) }}" class="a-composer" data-loading>
                @csrf

                <div class="a-field">
                    <label class="a-label" for="subject">Objet</label>
                    <input id="subject" name="subject" class="a-input" value="{{ old('subject', $defaultSubject) }}" required maxlength="180">
                    @if($errors->has('subject'))<span class="a-error">{{ $errors->first('subject') }}</span>@endif
                </div>

                <div class="a-field">
                    <label class="a-label" for="body">Message</label>
                    <textarea id="body" name="body" class="a-textarea" rows="9" required placeholder="Bonjour {{ $message->name }},&#10;&#10;Merci pour votre message…">{{ old('body') }}</textarea>
                    @if($errors->has('body'))<span class="a-error">{{ $errors->first('body') }}</span>@endif
                </div>

                <div class="a-form-actions">
                    <button type="submit" class="a-btn a-btn--primary">
                        <x-admin.icon name="send" :size="16" />
                        Envoyer la réponse
                    </button>
                    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode($defaultSubject) }}" class="a-btn a-btn--ghost">
                        <x-admin.icon name="external" :size="15" />
                        Ouvrir dans ma messagerie
                    </a>
                    <span class="a-hint">Une copie est ajoutée à la boîte contact@quisolideo.com.</span>
                </div>
            </form>
        </section>
    </div>

    <aside class="a-stack">
        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="user" :size="18" />
                        Coordonnées
                    </h2>
                </div>
            </div>

            <div class="a-meta-list">
                <div class="a-meta">
                    <x-admin.icon name="user" :size="16" />
                    <div>
                        <span>Nom</span>
                        <a href="{{ route('admin.messages.index', ['q' => $message->email]) }}">{{ $message->name }}</a>
                    </div>
                </div>
                <div class="a-meta">
                    <x-admin.icon name="at" :size="16" />
                    <div>
                        <span>Email</span>
                        <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                    </div>
                </div>
                <div class="a-meta">
                    <x-admin.icon name="clock" :size="16" />
                    <div>
                        <span>Reçu le</span>
                        {{ $message->created_at?->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                    </div>
                </div>
                <div class="a-meta">
                    <x-admin.icon name="reply" :size="16" />
                    <div>
                        <span>Réponses</span>
                        {{ $message->replies->count() }} envoyée{{ $message->replies->count() > 1 ? 's' : '' }}
                    </div>
                </div>
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:3">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="shield" :size="18" />
                        Bon à savoir
                    </h2>
                </div>
            </div>
            <div class="a-stack" style="gap:.6rem">
                <p class="a-hint" style="margin:0">
                    <strong style="color:var(--a-green-deep)">Double conservation.</strong>
                    Le message initial est enregistré dans l’admin et notifié dans la boîte Hostinger. Chaque réponse est archivée dans la conversation et copiée dans la boîte.
                </p>
                <p class="a-hint" style="margin:0">
                    <strong style="color:var(--a-green-deep)">Adresse d’envoi.</strong>
                    Les réponses partent depuis <a href="mailto:contact@quisolideo.com" style="color:var(--a-green);font-weight:700">contact@quisolideo.com</a>.
                </p>
            </div>
        </section>
    </aside>
</div>
@endsection
