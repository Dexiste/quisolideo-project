@extends('layouts.admin')

@section('title', 'Inscriptions')
@section('page-title', 'Inscriptions')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Candidatures</p>
        <h1 class="a-title">Inscriptions formations</h1>
        <p class="a-sub">Toutes les demandes reçues depuis les fiches formations.</p>
    </div>
    <div class="a-head-actions">
        <span class="a-badge a-badge--muted">
            <x-admin.icon name="clipboard" :size="13" />
            {{ $registrations->count() }} résultat{{ $registrations->count() > 1 ? 's' : '' }}
        </span>
    </div>
</div>

<form method="GET" class="a-filter a-reveal" style="--d:1" role="search">
    <div class="a-search">
        <x-admin.icon name="search" :size="16" />
        <input type="search" name="q" class="a-input" value="{{ request('q') }}" placeholder="Nom, email, téléphone…">
    </div>

    <select name="training_id" class="a-select" aria-label="Filtrer par formation">
        <option value="">Toutes les formations</option>
        @foreach($trainings as $training)
            <option value="{{ $training->id }}" {{ (string) request('training_id') === (string) $training->id ? 'selected' : '' }}>{{ $training->title }}</option>
        @endforeach
    </select>

    <div class="a-filter-actions">
        <button type="submit" class="a-btn a-btn--primary a-btn--sm">
            <x-admin.icon name="filter" :size="14" />
            Filtrer
        </button>
        @if(request()->hasAny(['q', 'training_id']))
            <a href="{{ route('admin.registrations.index') }}" class="a-btn a-btn--ghost a-btn--sm">
                <x-admin.icon name="close" :size="14" />
                Réinitialiser
            </a>
        @endif
    </div>
</form>

<div class="a-cards a-mt">
    @forelse($registrations as $index => $registration)
        @php
            $initials = mb_strtoupper(mb_substr($registration->first_name, 0, 1) . mb_substr($registration->last_name, 0, 1));
        @endphp
        <article class="a-item a-reveal" style="--d:{{ $index + 2 }}">
            <span class="a-list-avatar a-list-avatar--gold" style="width:46px;height:46px;border-radius:14px">{{ $initials ?: '?' }}</span>

            <div class="a-item-main">
                <h2 class="a-item-title">{{ $registration->first_name }} {{ $registration->last_name }}</h2>
                <p class="a-item-text">{{ $registration->email }}@if($registration->phone) · {{ $registration->phone }}@endif</p>
                <p class="a-item-text">
                    <span class="a-badge a-badge--green">{{ $registration->training?->title ?? 'Formation supprimée' }}</span>
                    <span class="a-badge a-badge--muted">
                        <x-admin.icon name="clock" :size="12" />
                        {{ $registration->created_at?->locale('fr')->isoFormat('D MMM YYYY à HH:mm') }}
                    </span>
                </p>
            </div>

            <div class="a-item-actions">
                <a href="{{ route('admin.registrations.show', $registration) }}" class="a-btn a-btn--primary a-btn--sm">
                    <x-admin.icon name="eye" :size="14" />
                    Consulter
                </a>
                <form action="{{ route('admin.registrations.destroy', $registration) }}" method="POST" data-confirm="Supprimer cette inscription ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="a-btn a-btn--danger a-btn--icon" title="Supprimer" aria-label="Supprimer l’inscription">
                        <x-admin.icon name="trash" :size="15" />
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="a-empty a-reveal" style="--d:2">
            <span class="a-empty-icon"><x-admin.icon name="clipboard" :size="24" /></span>
            <strong>Aucune inscription {{ request()->hasAny(['q', 'training_id']) ? 'ne correspond à ces filtres' : 'pour le moment' }}</strong>
            <p>{{ request()->hasAny(['q', 'training_id']) ? 'Modifiez vos critères pour retrouver une candidature.' : 'Les demandes envoyées depuis les fiches formations apparaîtront ici.' }}</p>
            @if(request()->hasAny(['q', 'training_id']))
                <a href="{{ route('admin.registrations.index') }}" class="a-btn a-btn--ghost a-btn--sm">Voir toutes les inscriptions</a>
            @endif
        </div>
    @endforelse
</div>
@endsection
