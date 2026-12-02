@extends('layouts.admin')

@section('title', 'Nouvelle formation')
@section('page-title', 'Nouvelle formation')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Catalogue</p>
        <h1 class="a-title">Nouvelle formation</h1>
        <p class="a-sub">Ajoutez un parcours avec ses contenus et médias.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.trainings.store') }}" enctype="multipart/form-data" data-loading>
    @csrf

    <div class="a-stack">
        <section class="a-card a-card--pad a-reveal" style="--d:1">
            <p class="a-section-label">Informations générales</p>
            <div class="a-form-grid">
                <div class="a-field">
                    <label class="a-label" for="title">Titre</label>
                    <input id="title" name="title" class="a-input" value="{{ old('title') }}" required>
                    @error('title')<span class="a-error">{{ $message }}</span>@enderror
                </div>
                <div class="a-field">
                    <label class="a-label" for="slug">Slug</label>
                    <input id="slug" name="slug" class="a-input" value="{{ old('slug') }}" required placeholder="design-graphique">
                    <span class="a-hint">Identifiant unique utilisé dans l’URL de la formation.</span>
                    @error('slug')<span class="a-error">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="a-field a-mt" style="margin-top:.85rem">
                <label class="a-label" for="short_description">Courte description</label>
                <input id="short_description" name="short_description" class="a-input" value="{{ old('short_description') }}" placeholder="Résumé affiché sur les cartes et listes.">
                @error('short_description')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <p class="a-section-label">Contenu</p>
            <div class="a-field">
                <label class="a-label" for="content">Présentation détaillée</label>
                <textarea id="content" name="content" class="a-textarea" rows="9" placeholder="Programme, objectifs, débouchés…">{{ old('content') }}</textarea>
                @error('content')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:3">
            <p class="a-section-label">Médias</p>

            <div class="a-form-grid">
                <div class="a-field">
                    <label class="a-label" for="image">Image principale</label>
                    <div class="a-file">
                        <x-admin.icon name="image" :size="18" />
                        <input id="image" type="file" name="image" accept="image/*">
                    </div>
                    <span class="a-hint">JPG, PNG ou WebP — 4 Mo maximum.</span>
                    @error('image')<span class="a-error">{{ $message }}</span>@enderror
                </div>

                <div class="a-field">
                    <label class="a-label" for="gallery_images">Galerie images</label>
                    <div class="a-file">
                        <x-admin.icon name="image" :size="18" />
                        <input id="gallery_images" type="file" name="gallery_images[]" accept="image/*" multiple>
                    </div>
                    <span class="a-hint">Plusieurs images possibles. La première peut servir de visuel.</span>
                    @php
                        $firstGalleryItemError = null;
                        foreach ($errors->getMessages() as $key => $messages) {
                            if (str_starts_with($key, 'gallery_images.') && isset($messages[0])) {
                                $firstGalleryItemError = $messages[0];
                                break;
                            }
                        }
                    @endphp
                    @if($firstGalleryItemError)<span class="a-error">{{ $firstGalleryItemError }}</span>@endif
                </div>
            </div>

            <div class="a-field a-mt" style="margin-top:.85rem">
                <label class="a-label" for="gallery_videos">Vidéos</label>
                <div class="a-file">
                    <x-admin.icon name="video" :size="18" />
                    <input id="gallery_videos" type="file" name="gallery_videos[]" accept="video/*" multiple>
                </div>
                <span class="a-hint">MP4 / WebM / MOV — 50 Mo maximum par vidéo.</span>
                @php
                    $firstVideoItemError = null;
                    foreach ($errors->getMessages() as $key => $messages) {
                        if (str_starts_with($key, 'gallery_videos.') && isset($messages[0])) {
                            $firstVideoItemError = $messages[0];
                            break;
                        }
                    }
                @endphp
                @if($firstVideoItemError)<span class="a-error">{{ $firstVideoItemError }}</span>@endif
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:4">
            <p class="a-section-label">Détails pratiques</p>
            <div class="a-form-grid a-form-grid--3">
                <div class="a-field">
                    <label class="a-label" for="seats">Places disponibles</label>
                    <input id="seats" name="seats" class="a-input" type="number" min="0" value="{{ old('seats') }}" placeholder="20">
                    @error('seats')<span class="a-error">{{ $message }}</span>@enderror
                </div>
                <div class="a-field">
                    <label class="a-label" for="price">Prix (FCFA)</label>
                    <input id="price" name="price" class="a-input" type="number" step="0.01" min="0" value="{{ old('price') }}" placeholder="150000">
                    @error('price')<span class="a-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="a-form-actions" style="margin-top:1rem">
                <button type="submit" class="a-btn a-btn--primary">
                    <x-admin.icon name="check" :size="16" />
                    Créer la formation
                </button>
                <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost">Annuler</a>
            </div>
        </section>
    </div>
</form>
@endsection
