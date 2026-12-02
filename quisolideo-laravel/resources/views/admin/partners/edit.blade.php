@extends('layouts.admin')

@section('title', 'Modifier ' . $partner->name)
@section('page-title', 'Modifier un partenaire')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Réseau</p>
        <h1 class="a-title">Modifier le partenaire</h1>
        <p class="a-sub">{{ $partner->name }} · mettez à jour les informations et le logo.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.partners.update', $partner->id) }}" enctype="multipart/form-data" data-loading>
    @csrf
    @method('PUT')

    <section class="a-card a-card--pad a-reveal" style="--d:1">
        <p class="a-section-label">Informations</p>

        <div class="a-form-grid">
            <div class="a-field">
                <label class="a-label" for="name">Nom</label>
                <input id="name" name="name" class="a-input" value="{{ old('name', $partner->name) }}" required>
                @error('name')<span class="a-error">{{ $message }}</span>@enderror
            </div>
            <div class="a-field">
                <label class="a-label" for="website">Site web</label>
                <input id="website" name="website" class="a-input" value="{{ old('website', $partner->website) }}">
                @error('website')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </div>

        <div class="a-field" style="margin-top:.85rem">
            <label class="a-label" for="description">Description</label>
            <textarea id="description" name="description" class="a-textarea" rows="4">{{ old('description', $partner->description) }}</textarea>
            @error('description')<span class="a-error">{{ $message }}</span>@enderror
        </div>

        <div class="a-field" style="margin-top:.85rem">
            <label class="a-label" for="logo">Logo</label>
            @if($partner->logo)
                <img src="{{ $partner->logo }}" alt="{{ $partner->name }}" class="a-preview a-preview--contain" style="margin-bottom:.35rem">
            @endif
            <div class="a-file">
                <x-admin.icon name="image" :size="18" />
                <input id="logo" type="file" name="logo" accept="image/*">
            </div>
            <span class="a-hint">Laisser vide pour conserver le logo actuel.</span>
            @error('logo')<span class="a-error">{{ $message }}</span>@enderror
        </div>

        <div class="a-form-actions" style="margin-top:1rem">
            <button type="submit" class="a-btn a-btn--primary">
                <x-admin.icon name="check" :size="16" />
                Enregistrer les modifications
            </button>
            <a href="{{ route('admin.partners.index') }}" class="a-btn a-btn--ghost">Annuler</a>
        </div>
    </section>
</form>
@endsection
