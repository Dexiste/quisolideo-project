@extends('layouts.admin')

@section('title', 'Modifier ' . $training->title)
@section('page-title', 'Modifier une formation')

@section('content')
<div class="a-page-head a-reveal" style="--d:0">
    <div>
        <p class="a-eyebrow">Catalogue</p>
        <h1 class="a-title">Modifier la formation</h1>
        <p class="a-sub">{{ $training->title }} · mettez à jour le contenu et les médias.</p>
    </div>
    <div class="a-head-actions">
        <a href="{{ route('trainings.show', $training->slug) }}" target="_blank" rel="noopener noreferrer" class="a-btn a-btn--ghost">
            <x-admin.icon name="eye" :size="15" />
            Voir en ligne
        </a>
        <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost">
            <x-admin.icon name="arrow-left" :size="15" />
            Retour
        </a>
    </div>
</div>

<form method="POST" action="{{ route('admin.trainings.update', $training->id) }}" enctype="multipart/form-data" data-loading>
    @csrf
    @method('PUT')

    <div class="a-stack">
        <section class="a-card a-card--pad a-reveal" style="--d:1">
            <p class="a-section-label">Informations générales</p>
            <div class="a-form-grid">
                <div class="a-field">
                    <label class="a-label" for="title">Titre</label>
                    <input id="title" name="title" class="a-input" value="{{ old('title', $training->title) }}" required>
                    @error('title')<span class="a-error">{{ $message }}</span>@enderror
                </div>
                <div class="a-field">
                    <label class="a-label" for="slug">Slug</label>
                    <input id="slug" name="slug" class="a-input" value="{{ old('slug', $training->slug) }}" required>
                    @error('slug')<span class="a-error">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="a-field" style="margin-top:.85rem">
                <label class="a-label" for="short_description">Courte description</label>
                <input id="short_description" name="short_description" class="a-input" value="{{ old('short_description', $training->short_description) }}">
                @error('short_description')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:2">
            <p class="a-section-label">Contenu</p>
            <div class="a-field">
                <label class="a-label" for="content">Présentation détaillée</label>
                <textarea id="content" name="content" class="a-textarea" rows="9">{{ old('content', $training->content) }}</textarea>
                @error('content')<span class="a-error">{{ $message }}</span>@enderror
            </div>
        </section>

        <section class="a-card a-card--pad a-reveal" style="--d:3">
            <p class="a-section-label">Médias</p>

            <div class="a-form-grid">
                <div class="a-field">
                    <label class="a-label" for="image">Image principale</label>
                    @if($training->image)
                        <img src="{{ $training->image }}" alt="{{ $training->title }}" class="a-preview" style="margin-bottom:.35rem">
                    @endif
                    <div class="a-file">
                        <x-admin.icon name="image" :size="18" />
                        <input id="image" type="file" name="image" accept="image/*">
                    </div>
                    <span class="a-hint">Laisser vide pour conserver l’image actuelle.</span>
                    @error('image')<span class="a-error">{{ $message }}</span>@enderror
                </div>

                <div class="a-field">
                    <label class="a-label" for="gallery_images">Galerie images</label>
                    @if($training->images && $training->images->count())
                        <div class="a-thumbs" style="margin-bottom:.35rem">
                            @foreach($training->images as $img)
                                <img src="{{ $img->path }}" alt="{{ $training->title }}">
                            @endforeach
                        </div>
                    @endif
                    <div class="a-file">
                        <x-admin.icon name="image" :size="18" />
                        <input id="gallery_images" type="file" name="gallery_images[]" accept="image/*" multiple>
                    </div>
                    <span class="a-hint">Les nouvelles images s’ajoutent à la galerie existante.</span>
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

            <div class="a-field" style="margin-top:.85rem">
                <label class="a-label" for="gallery_videos">Vidéos</label>
                @if($training->videos && $training->videos->count())
                    <div class="a-stack" style="gap:.55rem;margin-bottom:.4rem">
                        @foreach($training->videos as $video)
                            <div class="a-item" style="align-items:flex-start">
                                <video src="{{ $video->path }}" controls preload="metadata" style="width:170px;max-width:100%;border-radius:11px;background:#000"></video>
                                <div class="a-item-main">
                                    <label class="a-label" for="video-desc-{{ $video->id }}">Description vidéo</label>
                                    <textarea id="video-desc-{{ $video->id }}" name="video_descriptions[{{ $video->id }}]" class="a-textarea" rows="3" style="min-height:74px" placeholder="Description de la vidéo">{{ old('video_descriptions.' . $video->id, $video->description) }}</textarea>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div class="a-file">
                    <x-admin.icon name="video" :size="18" />
                    <input id="gallery_videos" type="file" name="gallery_videos[]" accept="video/*" multiple>
                </div>
                <span class="a-hint">Nouvelles vidéos : MP4 / WebM / MOV — 50 Mo maximum.</span>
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
                    <input id="seats" name="seats" class="a-input" type="number" min="0" value="{{ old('seats', $training->seats) }}">
                    @error('seats')<span class="a-error">{{ $message }}</span>@enderror
                </div>
                <div class="a-field">
                    <label class="a-label" for="price">Prix (FCFA)</label>
                    <input id="price" name="price" class="a-input" type="number" step="0.01" min="0" value="{{ old('price', $training->price) }}">
                    @error('price')<span class="a-error">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="a-form-actions" style="margin-top:1rem">
                <button type="submit" class="a-btn a-btn--primary">
                    <x-admin.icon name="check" :size="16" />
                    Enregistrer les modifications
                </button>
                <a href="{{ route('admin.trainings.index') }}" class="a-btn a-btn--ghost">Annuler</a>
            </div>
        </section>
    </div>
</form>
@endsection
