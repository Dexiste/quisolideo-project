@extends('layouts.admin')

@section('title', $registration->first_name . ' ' . $registration->last_name)
@section('page-title', 'Inscription')

@section('content')
@php
    $initials = mb_strtoupper(mb_substr($registration->first_name, 0, 1) . mb_substr($registration->last_name, 0, 1));
@endphp

<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Candidature</p>
        <h1 class="a-title">{{ $registration->first_name }} {{ $registration->last_name }}</h1>
        <p class="a-sub">Reçue le {{ $registration->created_at?->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.registrations.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
        <a href="mailto:{{ $registration->email }}" class="a-btn a-btn--primary">
            <x-admin.icon name="mail" :size="15" />
            Répondre par email
        </a>
        <form action="{{ route('admin.registrations.destroy', $registration) }}" method="POST" data-confirm="Supprimer cette inscription ?">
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
                        <x-admin.icon name="user" :size="18" />
                        Profil du candidat
                    </h2>
                    <p class="a-card-sub">Informations transmises via le formulaire d’inscription.</p>
                </div>
                <span class="a-list-avatar a-list-avatar--gold" style="width:44px;height:44px;border-radius:13px">{{ $initials ?: '?' }}</span>
            </div>

            <div class="a-data">
                <div>
                    <span>Prénom</span>
                    <strong>{{ $registration->first_name }}</strong>
                </div>
                <div>
                    <span>Nom</span>
                    <strong>{{ $registration->last_name }}</strong>
                </div>
                <div>
                    <span>Email</span>
                    <strong><a href="mailto:{{ $registration->email }}" style="color:var(--a-green-deep)">{{ $registration->email }}</a></strong>
                </div>
                <div>
                    <span>Téléphone</span>
                    <strong>{{ $registration->phone ?: 'Non renseigné' }}</strong>
                </div>
                <div>
                    <span>Niveau d’étude</span>
                    <strong>{{ $registration->education_level ?: 'Non renseigné' }}</strong>
                </div>
                <div>
                    <span>Formation</span>
                    <strong>{{ $registration->training?->title ?? 'Formation supprimée' }}</strong>
                </div>
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="mail-open" :size="18" />
                        Message du candidat
                    </h2>
                </div>
            </div>
            <div class="a-bubble" style="border-radius:14px">
                <div class="a-bubble-body">{{ $registration->message ?: 'Aucun message.' }}</div>
            </div>
        </section>
    </div>

    <aside class="a-stack">
        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="file" :size="18" />
                        Documents
                    </h2>
                </div>
            </div>

            @if($registration->photo_path)
                <img src="{{ $registration->photo_path }}" alt="Photo de {{ $registration->first_name }} {{ $registration->last_name }}" class="a-preview" style="max-width:100%;max-height:240px;width:100%;object-fit:cover">
            @else
                <div class="a-empty" style="padding:1.3rem .8rem">
                    <span class="a-empty-icon" style="width:42px;height:42px"><x-admin.icon name="image" :size="19" /></span>
                    <strong style="font-size:.78rem">Aucune photo</strong>
                    <p style="font-size:.7rem">Le candidat n’a pas joint de photo.</p>
                </div>
            @endif

            <div class="a-stack" style="gap:.45rem;margin-top:.8rem">
                @if($registration->photo_path)
                    <a href="{{ $registration->photo_path }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost a-btn--block">
                        <x-admin.icon name="eye" :size="15" />
                        Voir la photo
                    </a>
                @endif

                @if($registration->cv_path)
                    <a href="{{ $registration->cv_path }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost a-btn--block">
                        <x-admin.icon name="file" :size="15" />
                        Télécharger le CV
                    </a>
                @else
                    <span class="a-hint" style="text-align:center">Aucun CV joint.</span>
                @endif

                <a href="mailto:{{ $registration->email }}" class="a-btn a-btn--primary a-btn--block">
                    <x-admin.icon name="mail" :size="15" />
                    Contacter le candidat
                </a>
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:3">
            <div class="a-card-head">
                <div>
                    <h2 class="a-card-title">
                        <x-admin.icon name="sparkles" :size="18" />
                        Suivi
                    </h2>
                </div>
            </div>
            <div class="a-meta-list">
                <div class="a-meta">
                    <x-admin.icon name="calendar" :size="16" />
                    <div>
                        <span>Date de réception</span>
                        {{ $registration->created_at?->locale('fr')->isoFormat('D MMMM YYYY à HH:mm') }}
                    </div>
                </div>
                <div class="a-meta">
                    <x-admin.icon name="book" :size="16" />
                    <div>
                        <span>Formation visée</span>
                        {{ $registration->training?->title ?? 'Formation supprimée' }}
                    </div>
                </div>
            </div>
        </section>
    </aside>
</div>
@endsection
