@extends('layouts.admin')

@section('title', 'Partenaires')
@section('page-title', 'Partenaires')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Réseau</p>
        <h1 class="a-title">Partenaires</h1>
        <p class="a-sub">Mettez à jour le réseau de partenaires et leurs liens.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.partners.create') }}" class="a-btn a-btn--primary">
            <x-admin.icon name="plus" :size="16" />
            Nouveau partenaire
        </a>
    </div>
</div>

<form method="GET" class="a-filter a-reveal" style="--d:1" role="search">
    <div class="a-search">
        <x-admin.icon name="search" :size="16" />
        <input type="search" name="q" class="a-input" value="{{ request('q') }}" placeholder="Rechercher un partenaire…">
    </div>
    <div class="a-filter-actions">
        <button type="submit" class="a-btn a-btn--primary a-btn--sm">
            <x-admin.icon name="search" :size="14" />
            Rechercher
        </button>
        @if(request('q'))
            <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost a-btn--sm">
                <x-admin.icon name="close" :size="14" />
                Effacer
            </a>
        @endif
    </div>
</form>

<div class="a-cards a-mt">
    @forelse($partners as $index => $partner)
        <article class="a-item a-reveal" style="--d:{{ $index + 2 }}">
            @if($partner->logo)
                <span class="a-cover" style="background-image:url('{{ $partner->logo }}');background-size:contain;background-repeat:no-repeat;background-color:#fff" role="img" aria-label="Logo de {{ $partner->name }}"></span>
            @else
                <span class="a-cover a-cover--empty"><x-admin.icon name="users" :size="22" /></span>
            @endif

            <div class="a-item-main">
                <h2 class="a-item-title">{{ $partner->name }}</h2>
                <p class="a-item-text">
                    @if($partner->website)
                        <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" style="color:var(--a-green);font-weight:650">{{ $partner->website }}</a>
                    @else
                        Aucun site renseigné
                    @endif
                </p>
                @if($partner->description)
                    <p class="a-item-text">{{ \Illuminate\Support\Str::limit($partner->description, 120) }}</p>
                @endif
            </div>

            <div class="a-item-actions">
                @if($partner->website)
                    <a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost a-btn--icon" title="Ouvrir le site" aria-label="Ouvrir le site du partenaire">
                        <x-admin.icon name="external" :size="15" />
                    </a>
                @endif
                <a href="{{ route('admin.partners.edit', $partner->id) }}" class="a-btn a-btn--soft a-btn--sm">
                    <x-admin.icon name="pen" :size="14" />
                    Modifier
                </a>
                <form action="{{ route('admin.partners.destroy', $partner->id) }}" method="POST" data-confirm="Supprimer ce partenaire ?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="a-btn a-btn--danger a-btn--icon" title="Supprimer" aria-label="Supprimer le partenaire">
                        <x-admin.icon name="trash" :size="15" />
                    </button>
                </form>
            </div>
        </article>
    @empty
        <div class="a-empty a-reveal" style="--d:2">
            <span class="a-empty-icon"><x-admin.icon name="users" :size="24" /></span>
            <strong>Aucun partenaire {{ request('q') ? 'ne correspond à cette recherche' : 'pour le moment' }}</strong>
            <p>{{ request('q') ? 'Essayez un autre mot-clé.' : 'Ajoutez les organisations qui accompagnent vos formations et vos actions.' }}</p>
            @if(request('q'))
                <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost a-btn--sm">Voir tous les partenaires</a>
            @else
                <a href="{{ route('admin.partners.create') }}" class="a-btn a-btn--primary a-btn--sm">
                    <x-admin.icon name="plus" :size="14" />
                    Ajouter un partenaire
                </a>
            @endif
        </div>
    @endforelse
</div>
@endsection
