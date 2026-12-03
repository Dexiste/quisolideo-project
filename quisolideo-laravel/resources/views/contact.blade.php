@extends('layouts.app')

@section('title', 'Contact — Éditions Qui Soli Deo')
@section('meta_description', "Contactez les Éditions Qui Soli Deo : formations, partenariats, édition et impression. Réponse sous 24 à 48 heures ouvrées.")

@section('content')
<div class="contact-page">

  <header class="about-hero contact-hero">
    <div class="container px-3 px-md-4">
      <div class="about-hero-grid">
        <div>
          <span class="about-hero-eyebrow">Contact</span>
          <h1>Parlons de votre <em>projet</em>.</h1>
          <p class="about-hero-lead">
            Une question sur une formation, un partenariat ou un devis d'impression&nbsp;?
            Écrivez-nous : nous identifions la bonne personne et revenons vers vous sous 24 à 48 heures ouvrées.
          </p>
          <div class="about-hero-actions">
            <a href="#formulaire" class="btn btn-light">Écrire un message</a>
            <a href="{{ route('trainings.index') }}" class="btn btn-outline-light">Voir les formations</a>
          </div>
        </div>

        <aside class="about-hero-panel">
          <p class="about-hero-panel-title">Nous traitons</p>
          <ul class="about-hero-facts">
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">01</span>
              <span>
                <strong>Formations &amp; inscriptions</strong>
                <span>Parcours, calendrier et conditions d'admission.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">02</span>
              <span>
                <strong>Partenariats &amp; projets</strong>
                <span>Actions communes, interventions et appuis.</span>
              </span>
            </li>
            <li class="about-hero-fact">
              <span class="about-hero-fact-num">03</span>
              <span>
                <strong>Édition &amp; impression</strong>
                <span>Devis, supports de communication et accompagnement de projets.</span>
              </span>
            </li>
          </ul>
        </aside>
      </div>
    </div>
  </header>

  <section class="contact-main" id="formulaire">
    <div class="container px-3 px-md-4">
      @if(session('success'))
        <div class="contact-flash contact-flash--ok" role="status">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="m8.5 12.2 2.4 2.4 4.6-4.9"></path>
          </svg>
          <div>
            <strong>Message envoyé</strong>
            <span>{{ session('success') }}</span>
          </div>
        </div>
      @endif

      @if($errors->any())
        <div class="contact-flash contact-flash--error" role="alert">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9"></circle>
            <path d="M12 7.5v5.2"></path>
            <path d="M12 16.4h.01"></path>
          </svg>
          <div>
            <strong>Merci de vérifier votre message</strong>
            <span>{{ $errors->first() }}</span>
          </div>
        </div>
      @endif

      <div class="contact-grid">
        <aside class="contact-aside">
          <span class="contact-kicker">Comment ça se passe</span>
          <h2 class="contact-aside-title">Une réponse claire, rapidement</h2>

          <ol class="contact-steps">
            <li>
              <span class="contact-step-num" aria-hidden="true">1</span>
              <div>
                <strong>Vous écrivez</strong>
                <p>Décrivez votre besoin en quelques lignes et choisissez le sujet concerné.</p>
              </div>
            </li>
            <li>
              <span class="contact-step-num" aria-hidden="true">2</span>
              <div>
                <strong>Nous orientons</strong>
                <p>Votre demande est transmise à la personne responsable du domaine.</p>
              </div>
            </li>
            <li>
              <span class="contact-step-num" aria-hidden="true">3</span>
              <div>
                <strong>Nous répondons</strong>
                <p>Vous recevez une réponse utile, avec les prochaines étapes si besoin.</p>
              </div>
            </li>
          </ol>

          <div class="contact-aside-meta">
            <div>
              <span>Délai de réponse</span>
              <strong>24 à 48 h ouvrées</strong>
            </div>
            <div>
              <span>Zone</span>
              <strong>Bénin · Afrique de l'Ouest</strong>
            </div>
            <div>
              <span>Email</span>
              <strong><a href="mailto:contact@quisolideo.com">contact@quisolideo.com</a></strong>
            </div>
            <div>
              <span>Téléphone</span>
              <strong>
                <a href="tel:+2290197340020">+229 01 97 34 00 20</a><br>
                <a href="tel:+2290144255472">+229 01 44 25 54 72</a>
              </strong>
            </div>
          </div>

          <div class="contact-quick-links">
            <a href="{{ route('trainings.index') }}" class="contact-quick-link">
              Parcourir les formations
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path>
              </svg>
            </a>
            <a href="{{ route('partners.index') }}" class="contact-quick-link">
              Devenir partenaire
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path>
              </svg>
            </a>
          </div>
        </aside>

        <article class="contact-form-card">
          <header class="contact-form-head">
            <span class="contact-kicker">Formulaire</span>
            <h2>Envoyer un message</h2>
            <p>Les champs marqués d'un <span class="req" aria-hidden="true">*</span> sont obligatoires.</p>
          </header>

          <form method="POST" action="{{ route('contact.submit') }}" class="contact-form-grid"
                toolname="send_contact_message"
                tooldescription="Envoyer un message aux Éditions Qui Soli Deo : contact, formation, partenariat ou devis d'impression.">
            @csrf

            <div class="contact-field">
              <label for="contact-name">Nom complet <span class="req" aria-hidden="true">*</span></label>
              <input
                id="contact-name" name="name" type="text"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" autocomplete="name"
                placeholder="Ex. Amina Dossou"
                toolparamdescription="Nom complet de la personne qui écrit."
                required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="contact-field">
              <label for="contact-email">Adresse email <span class="req" aria-hidden="true">*</span></label>
              <input
                id="contact-email" name="email" type="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" autocomplete="email"
                placeholder="vous@exemple.com"
                toolparamdescription="Adresse email pour recevoir la réponse."
                required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="contact-field contact-field--full">
              <label for="contact-subject">Sujet <span class="contact-optional">(facultatif)</span></label>
              <select id="contact-subject" name="subject" class="form-select @error('subject') is-invalid @enderror"
                      toolparamdescription="Sujet de la demande : formation, partenariat, édition, presse ou autre.">
                <option value="">Choisissez un sujet</option>
                @foreach([
                  'Formation & inscription',
                  'Partenariat',
                  'Édition / impression',
                  'Presse / communication',
                  'Autre demande',
                ] as $subjectOption)
                  <option value="{{ $subjectOption }}" @selected(old('subject') === $subjectOption)>{{ $subjectOption }}</option>
                @endforeach
              </select>
              @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="contact-field contact-field--full">
              <label for="contact-message">Message <span class="req" aria-hidden="true">*</span></label>
              <textarea
                id="contact-message" name="message" rows="7"
                class="form-control @error('message') is-invalid @enderror"
                placeholder="Décrivez votre besoin, votre projet ou votre question…"
                toolparamdescription="Message détaillé décrivant la demande."
                required>{{ old('message') }}</textarea>
              @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
              <div class="contact-hint">Plus votre message est précis, plus notre réponse sera utile.</div>
            </div>

            <div class="contact-submit-row">
              <p class="contact-consent">
                En envoyant ce formulaire, vous acceptez d'être recontacté au sujet de votre demande.
                Vos données ne sont jamais partagées.
              </p>
              <button class="btn contact-submit-btn" type="submit">
                Envoyer le message
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M22 2 11 13"></path>
                  <path d="M22 2 15 22l-4-9-9-4Z"></path>
                </svg>
              </button>
            </div>
          </form>
        </article>
      </div>
    </div>
  </section>

  <section class="contact-faq-section">
    <div class="container px-3 px-md-4">
      <div class="contact-faq-head">
        <span class="contact-kicker">Questions fréquentes</span>
        <h2>Avant de nous écrire</h2>
      </div>

      <div class="contact-faq-grid">
        <article class="contact-faq">
          <h3>Comment s'inscrire à une formation&nbsp;?</h3>
          <p>Choisissez un parcours dans le catalogue, puis remplissez le formulaire d'inscription. Notre équipe confirme votre place et le calendrier.</p>
          <a href="{{ route('trainings.index') }}">Voir le catalogue</a>
        </article>

        <article class="contact-faq">
          <h3>Réalisez-vous des travaux d'impression&nbsp;?</h3>
          <p>Oui. Édition, impression et supports de communication font partie de nos métiers. Décrivez votre besoin pour recevoir un devis adapté.</p>
          <a href="#formulaire">Demander un devis</a>
        </article>

        <article class="contact-faq">
          <h3>Peut-on visiter l'atelier&nbsp;?</h3>
          <p>Les visites se font sur rendez-vous, dans le cadre d'un projet de formation ou de partenariat. Écrivez-nous pour convenir d'une date.</p>
          <a href="#formulaire">Proposer une visite</a>
        </article>
      </div>
    </div>
  </section>
</div>
@endsection
