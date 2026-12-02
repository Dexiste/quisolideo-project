@extends('layouts.admin')

@section('title', 'Formations')
@section('page-title', 'Formations')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Catalogue</p>
        <h1 class="a-title">Formations</h1>
        <p class="a-sub">Créez et maintenez les parcours visibles sur le site public.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.trainings.create') }}" class="a-btn a-btn--primary">
            <x-admin.icon name="plus" :size="16" />
            Nouvelle formation
        </a>
    </div>
</div>

<form method="GET" class="a-filter a-reveal" style="--d:1" role="search">
    <div class="a-search">
        <x-admin.icon name="search" :size="16" />
        <input type="search" name="q" class="a-input" value="{{ request('q') }}" placeholder="Rechercher une formation…">
    </div>
    <div class="a-filter-actions">
        <button type="submit" class="a-btn a-btn--primary a-btn--sm">
            <x-admin.icon name="search" :size="14" />
            Rechercher
        </button>
        @if(request('q'))
            <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost a-btn--sm">
                <x-admin.icon name="close" :size="14" />
                Effacer
            </a>
        @endif
    </div>
</form>

<div class="a-cards a-mt">
    @forelse($trainings as $index => $training)
        <article class="a-item a-reveal" style="--d:{{ $index + 2 }}">
            @if($training->image)
                <span class="a-cover" style="background-image:url('{{ $training->image }}')" role="img" aria-label="Visuel de {{ $training->title }}"></span>
            @else
                <span class="a-cover a-cover--empty"><x-admin.icon name="image" :size="22" /></span>
            @endif

            <div class="a-item-main">
                <h2 class="a-item-title">
                    {{ $training->title }}
                    @if((int) $training->seats > 0)
                        <span class="a-badge a-badge--green">{{ $training->seats }} place{{ $training->seats > 1 ? 's' : '' }}</span>
                    @endif
                    @if((float) $training->price > 0)
                        <span class="a-badge a-badge--gold">{{ number_format((float) $training->price, 0, ',', ' ') }} FCFA</span>
                    @endif
                </h2>
                <p class="a-item-text">{{ \Illuminate\Support\Str::limit(strip_tags((string) $training->short_description), 140) ?: 'Description à venir.' }}</p>
                <p class="a-item-text" style="font-size:.67rem;color:rgba(99,117,106,.8);margin-top:.25rem">
                    <x-admin.icon name="clock" :size="12" style="vertical-align:-2px;margin-right:.2rem" />
                    Mise en ligne le {{ $training->created_at?->locale('fr')->isoFormat('D MMM YYYY') }}
                </p>
            </div>

            <div class="a-item-actions">
                <a href="{{ route('trainings.show', $training->slug) }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost a-btn--icon" title="Voir sur le site" aria-label="Voir la formation sur le site">
                    <x-admin.icon name="eye" :size="15" />
                </a>
                <a href="{{ route('admin.trainings.edit', $training->id) }}" class="a-btn a-btn--soft a-btn--sm">
                    <x-admin.icon name="pen" :size="14" />
                    Modifier
                </a>
                <form action="{{ route('admin.trainings.destroy', $training->id) }}" method="POST" data-confirm="Supprimer cette formation ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="a-btn a-btn--danger a-btn--icon" title="Supprimer" aria-label="Supprimer la formation">
                        <x-admin.icon name="trash" :size="15" />
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="a-empty a-reveal" style="--d:2">
            <span class="a-empty-icon"><x-admin.icon name="book" :size="24" /></span>
            <strong>Aucune formation {{ request('q') ? 'ne correspond à cette recherche' : 'pour le moment' }}</strong>
            <p>{{ request('q') ? 'Essayez un autre mot-clé ou affichez tout le catalogue.' : 'Commencez par créer votre première formation pour alimenter le site.' }}</p>
            @if(request('q'))
                <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost a-btn--sm">Voir tout le catalogue</a>
            @else
                <a href="{{ route('admin.trainings.create') }}" class="a-btn a-btn--primary a-btn--sm">
                    <x-admin.icon name="plus" :size="14" />
                    Créer une formation
                </a>
            @endif
        </div>
    @endforelse
</div>
@endsection
