@extends('layouts.admin')

@section('title', 'Nouveau partenaire')
@section('page-title', 'Nouveau partenaire')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Réseau</p>
        <h1 class="a-title">Nouveau partenaire</h1>
        <p class="a-sub">Ajoutez un partenaire avec son logo et son lien.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.partners.store') }}" enctype="multipart/form-data" data-loading>
    @csrf

    <section class="a-card a-card--pad a-reveal" style="--d:1">
        <p class="a-section-label">Informations</p>

        <div class="a-form-grid">
            <div class="a-field">
                <label class="a-label" for="name">Nom</label>
                <input id="name" name="name" class="a-input" value="{{ old('name') }}" required>
                @error('name')<span class="a-error">{{ $message }}</span>@enderror
            </div>
            <div class="a-field">
                <label class="a-label" for="website">Site web</label>
                <input id="website" name="website" class="a-input" value="{{ old('website') }}" placeholder="https://…">
                @error('website')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="a-field" style="margin-top:.85rem">
            <label class="a-label" for="description">Description</label>
            <textarea id="description" name="description" class="a-textarea" rows="4">{{ old('description') }}</textarea>
            @error('description')<span class="a-error">{{ $message }}</span>@enderror
        </div>

        <div class="a-field" style="margin-top:.85rem">
            <label class="a-label" for="logo">Logo</label>
            <div class="a-file">
                <x-admin.icon name="image" :size="18" />
                <input id="logo" type="file" name="logo" accept="image/*">
            </div>
            <span class="a-hint">JPG, PNG ou WebP — 4 Mo maximum.</span>
            @error('logo')<span class="a-error">{{ $message }}</span>@enderror
        </div>

        <div class="a-form-actions" style="margin-top:1rem">
            <button type="submit" class="a-btn a-btn--primary">
                <x-admin.icon name="check" :size="16" />
                Créer le partenaire
            </button>
            <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost">Annuler</a>
        </div>
    </section>
</form>
@endsection
