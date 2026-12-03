<?php

namespace App\Support;

use App\Models\Training;
use Illuminate\Support\Str;

class MarkdownPages
{
    public function home(): string
    {
        $trainings = PublicContent::trainings();

        $lines = [
            '# '.SiteProfile::NAME,
            '',
            '> '.SiteProfile::DESCRIPTION,
            '',
            '## En bref',
            '',
            '- Site : '.SiteProfile::url('/'),
            '- Email : '.SiteProfile::EMAIL,
            '- Téléphones : '.implode(' · ', SiteProfile::PHONES),
            '- Pays : Bénin',
            '- Langue : français',
            '',
            '## Mission',
            '',
            "Les Éditions Qui Soli Deo forment les jeunes dans leurs ateliers, les accompagnent vers l'emploi, le stage ou l'entrepreneuriat, et mettent leur savoir-faire en édition et en imprimerie au service de leurs clients.",
            '',
            "## Domaines d'intervention",
            '',
            '- Formation et insertion des jeunes',
            '- Programmes LIME / EQD',
            '- Conception graphique et PAO',
            '- Imprimerie offset',
            '- Imprimerie numérique',
            '- Reprographie et reliure',
            '',
            '## Programmes phares',
            '',
            '- **LIME / EQD** : employabilité, incubation de projets et renforcement des capacités.',
            "- **Executive DBA (EDBA)** : doctorat des dirigeants et experts de haut niveau, niveau BAC+8, en partenariat avec l'Académie des Sciences du Management de Paris (ASMP).",
            '',
            '## Formations',
            '',
        ];

        if ($trainings->isEmpty()) {
            $lines[] = 'Le catalogue est en cours de mise à jour.';
        } else {
            foreach ($trainings as $training) {
                $lines[] = $this->trainingLine($training);
            }
        }

        $lines[] = '';
        $lines[] = '## Pages';
        $lines[] = '';

        foreach (PublicContent::sitePages() as $page) {
            $lines[] = '- ['.$page['title'].']('.$page['url'].'): '.$page['description'];
        }

        $lines[] = '';
        $lines[] = '## Contact';
        $lines[] = '';
        $lines[] = '- Email : '.SiteProfile::EMAIL;
        $lines[] = '- Téléphones : '.implode(' · ', SiteProfile::PHONES);
        $lines[] = '- Formulaire : '.SiteProfile::url('/contact').'#formulaire';

        return $this->finish($lines);
    }

    public function about(): string
    {
        $lines = [
            '# À propos — '.SiteProfile::NAME,
            '',
            '> '.SiteProfile::DESCRIPTION,
            '',
            '## Identité',
            '',
            '- Nom : '.SiteProfile::NAME,
            '- Pays : Bénin',
            '- Zone : Afrique de l\'Ouest',
            '- Email : '.SiteProfile::EMAIL,
            '- Téléphones : '.implode(' · ', SiteProfile::PHONES),
            '- Site : '.SiteProfile::url('/'),
            '',
            '## Mission',
            '',
            "Former les jeunes et les mener vers l'entreprise : transmettre des compétences utiles, accompagner chaque parcours vers un emploi, un stage ou un projet, et mettre le savoir-faire graphique et éditorial au service des clients.",
            '',
            '## Vision',
            '',
            "Contribuer au développement des compétences professionnelles et à la promotion des métiers au Bénin et au-delà, en formant une génération de professionnels compétents, créatifs et capables de répondre aux exigences du monde du travail.",
            '',
            "## Domaines d'intervention",
            '',
            '- Formation et insertion des jeunes',
            '- Programmes LIME / EQD',
            '- Conception graphique et PAO',
            '- Imprimerie offset',
            '- Imprimerie numérique',
            '- Reprographie et reliure',
            '',
            '## Direction',
            '',
            '- Dr Jesutin Herman HOUNKPONOU — Président-Directeur Général',
            '',
            '## Valeurs',
            '',
            '- Qualité',
            '- Professionnalisme',
            '- Créativité',
            '- Innovation',
            '- Transmission du savoir',
            '- Satisfaction client',
            '',
            '## Pages',
            '',
            '- [Accueil]('.SiteProfile::url('/').')',
            '- [Formations]('.SiteProfile::url('/formations').')',
            '- [Partenaires]('.SiteProfile::url('/partners').')',
            '- [Contact]('.SiteProfile::url('/contact').')',
            '- [Mentions légales]('.SiteProfile::url('/mentions').')',
            '- [Politique de confidentialité]('.SiteProfile::url('/politique').')',
        ];

        return $this->finish($lines);
    }

    public function trainings(): string
    {
        $all = PublicContent::trainings();

        $programmes = $all
            ->filter(fn (Training $training) => Str::startsWith((string) $training->slug, 'lime-eqd-'))
            ->values();

        $formations = $all
            ->reject(fn (Training $training) => Str::startsWith((string) $training->slug, 'lime-eqd-'))
            ->values();

        $lines = [
            '# Formations et programmes — '.SiteProfile::NAME,
            '',
            '> Parcours professionnels, programmes LIME / EQD et Executive DBA (EDBA) avec l\'ASMP-France.',
            '',
            '## Entrepreneuriat et formations professionnelles',
            '',
        ];

        if ($formations->isEmpty()) {
            $lines[] = 'Le catalogue des formations est en cours de mise à jour.';
        } else {
            foreach ($formations as $training) {
                $lines[] = $this->trainingLine($training);
            }
        }

        $lines[] = '';
        $lines[] = '## Programmes LIME / EQD';
        $lines[] = '';

        if ($programmes->isEmpty()) {
            $lines[] = 'Les programmes LIME / EQD sont présentés sur la page des formations.';
        } else {
            foreach ($programmes as $training) {
                $lines[] = $this->trainingLine($training);
            }
        }

        $lines[] = '';
        $lines[] = '## Executive DBA (EDBA)';
        $lines[] = '';
        $lines[] = "- **Executive Doctorate in Business Administration (EDBA)** : doctorat des dirigeants et experts de haut niveau, niveau BAC+8, en partenariat avec l'Académie des Sciences du Management de Paris (ASMP).";
        $lines[] = '- Page : '.SiteProfile::url('/formations?tab=edba');
        $lines[] = '- Contacts EDBA : '.implode(' · ', SiteProfile::PHONES);
        $lines[] = '';
        $lines[] = '## S\'inscrire';
        $lines[] = '';
        $lines[] = 'Chaque fiche de formation propose un formulaire d\'inscription. Pour une question préalable, utilisez le formulaire de contact : '.SiteProfile::url('/contact').'#formulaire.';

        return $this->finish($lines);
    }

    public function training(string $slug): string
    {
        $training = Training::query()
            ->where('slug', $slug)
            ->with(['images', 'videos'])
            ->first();

        if (! $training) {
            abort(404);
        }

        $url = SiteProfile::url('/formations/'.rawurlencode((string) $training->slug));

        $lines = [
            '# '.$training->title,
            '',
            '> '.PublicContent::trainingDescription($training),
            '',
            '## Informations pratiques',
            '',
            '- URL : '.$url,
            '- Type : '.(Str::startsWith((string) $training->slug, 'lime-eqd-') ? 'Programme LIME / EQD' : 'Formation professionnelle'),
        ];

        $price = $this->priceLabel($training);

        if ($price !== null) {
            $lines[] = '- Tarif : '.$price;
        } else {
            $lines[] = '- Tarif : sur devis';
        }

        if ((int) $training->seats > 0) {
            $lines[] = '- Places : '.(int) $training->seats;
        }

        $lines[] = '- Inscription : '.SiteProfile::url('/formations/'.rawurlencode((string) $training->slug).'/inscription');
        $lines[] = '';
        $lines[] = '## Présentation';
        $lines[] = '';

        $content = PublicContent::plainText($training->content);
        $lines[] = $content !== '' ? $content : PublicContent::trainingDescription($training);
        $lines[] = '';
        $lines[] = '## Contact';
        $lines[] = '';
        $lines[] = '- Email : '.SiteProfile::EMAIL;
        $lines[] = '- Téléphones : '.implode(' · ', SiteProfile::PHONES);
        $lines[] = '- Formulaire : '.SiteProfile::url('/contact').'#formulaire';

        return $this->finish($lines);
    }

    public function partners(): string
    {
        $partners = PublicContent::partners();

        $lines = [
            '# Partenaires — '.SiteProfile::NAME,
            '',
            "> Institutions, entreprises et acteurs de terrain qui accompagnent les Éditions Qui Soli Deo.",
            '',
            '## Le réseau',
            '',
        ];

        if ($partners->isEmpty()) {
            $lines[] = 'Le réseau se construit. Les partenaires seront présentés ici prochainement.';
        } else {
            foreach ($partners as $partner) {
                $name = PublicContent::oneLine((string) ($partner->name ?? '')) ?: 'Partenaire';
                $description = PublicContent::oneLine(PublicContent::plainText($partner->description));
                $website = trim((string) ($partner->website ?? ''));

                if ($website !== '' && ! preg_match('~^https?://~i', $website)) {
                    $website = 'https://'.$website;
                }

                $line = '- **'.$name.'**';

                if ($description !== '') {
                    $line .= ' — '.$description;
                }

                if ($website !== '') {
                    $line .= ' — [Site]('.$website.')';
                }

                $lines[] = $line;
            }
        }

        $lines[] = '';
        $lines[] = '## Devenir partenaire';
        $lines[] = '';
        $lines[] = 'Pour construire un partenariat, écrivez aux Éditions Qui Soli Deo : '.SiteProfile::url('/contact').'#formulaire.';

        return $this->finish($lines);
    }

    public function contact(): string
    {
        $lines = [
            '# Contact — '.SiteProfile::NAME,
            '',
            '> Une question sur une formation, un partenariat ou un devis d\'impression ? Écrivez-nous.',
            '',
            '## Coordonnées',
            '',
            '- Email : '.SiteProfile::EMAIL,
            '- Téléphones : '.implode(' · ', SiteProfile::PHONES),
            '- Zone : Bénin · Afrique de l\'Ouest',
            '- Délai de réponse : 24 à 48 heures ouvrées',
            '- Formulaire : '.SiteProfile::url('/contact').'#formulaire',
            '',
            '## Sujets traités',
            '',
            '- Formation et inscription',
            '- Partenariat',
            '- Édition et impression',
            '- Presse et communication',
            '- Autre demande',
            '',
            '## Pages utiles',
            '',
            '- [Formations]('.SiteProfile::url('/formations').')',
            '- [Partenaires]('.SiteProfile::url('/partners').')',
            '- [À propos]('.SiteProfile::url('/a-propos').')',
            '- [Mentions légales]('.SiteProfile::url('/mentions').')',
            '- [Politique de confidentialité]('.SiteProfile::url('/politique').')',
        ];

        return $this->finish($lines);
    }

    public function mentions(): string
    {
        $lines = [
            '# Mentions légales — '.SiteProfile::NAME,
            '',
            '> Informations légales relatives au site des Éditions Qui Soli Deo.',
            '',
            '## Éditeur du site',
            '',
            '- Raison sociale : '.SiteProfile::NAME,
            '- Email : '.SiteProfile::EMAIL,
            '- Adresse : à compléter (information non publiée à ce jour)',
            '- Immatriculation : à compléter',
            '',
            '## Hébergement',
            '',
            '- Hébergeur : à compléter',
            "- Adresse de l'hébergeur : à compléter",
            '- Téléphone : à compléter',
            '',
            '## Propriété intellectuelle',
            '',
            "L'ensemble des contenus présents sur ce site (textes, visuels, logos et éléments graphiques) est protégé par le droit de la propriété intellectuelle. Toute reproduction, représentation, modification ou diffusion, totale ou partielle, sans autorisation écrite préalable des Éditions Qui Soli Deo est interdite.",
            '',
            '## Pages',
            '',
            '- [Accueil]('.SiteProfile::url('/').')',
            '- [Politique de confidentialité]('.SiteProfile::url('/politique').')',
            '- [Contact]('.SiteProfile::url('/contact').')',
        ];

        return $this->finish($lines);
    }

    public function politique(): string
    {
        $lines = [
            '# Politique de confidentialité — '.SiteProfile::NAME,
            '',
            '> Transparence sur la collecte et l\'utilisation des données du site.',
            '',
            '## Données collectées',
            '',
            'Nous collectons uniquement les informations transmises volontairement :',
            '',
            '- via le formulaire de contact : nom, adresse email, sujet et message ;',
            '- via les formulaires d\'inscription aux formations : nom, adresse email, coordonnées éventuelles, parcours choisi et message ;',
            '- via l\'inscription à la newsletter : adresse email.',
            '',
            '## Finalités',
            '',
            '- Répondre aux demandes et sollicitations ;',
            '- Organiser les inscriptions et le suivi des formations ;',
            '- Gérer les partenariats et les projets communs ;',
            '- Envoyer la newsletter lorsque vous y avez consenti.',
            '',
            '## Base légale et conservation',
            '',
            "Les données sont traitées sur la base du consentement lorsque vous remplissez un formulaire, et de l'intérêt légitime des Éditions Qui Soli Deo à répondre aux sollicitations. Elles sont conservées le temps nécessaire au traitement de la demande et au suivi de la relation, puis supprimées ou anonymisées.",
            '',
            '## Destinataires et sécurité',
            '',
            "Les données sont destinées aux personnes habilitées des Éditions Qui Soli Deo. Elles ne sont ni vendues ni cédées à des tiers. Des mesures techniques et organisationnelles raisonnables sont mises en œuvre pour en assurer la protection.",
            '',
            '## Cookies',
            '',
            "Le site n'utilise pas de cookies publicitaires ou de suivi. Seuls des cookies techniques nécessaires à son fonctionnement peuvent être déposés.",
            '',
            '## Vos droits',
            '',
            "Vous pouvez demander l'accès, la rectification, la suppression ou la limitation du traitement de vos données, ainsi que vous opposer à leur utilisation. Pour exercer ces droits, adressez votre demande via le formulaire de contact du site.",
            '',
            '## Pages',
            '',
            '- [Accueil]('.SiteProfile::url('/').')',
            '- [Mentions légales]('.SiteProfile::url('/mentions').')',
            '- [Contact]('.SiteProfile::url('/contact').')',
        ];

        return $this->finish($lines);
    }

    public function llms(): string
    {
        $trainings = PublicContent::trainings();
        $partners = PublicContent::partners();

        $lines = [
            '# '.SiteProfile::NAME,
            '',
            '> '.SiteProfile::DESCRIPTION,
            '',
            '### Informations',
            '',
            '- Site : '.SiteProfile::url('/'),
            '- Email : '.SiteProfile::EMAIL,
            '- Téléphones : '.implode(' · ', SiteProfile::PHONES),
            '- Pays : Bénin',
            '- Langue : français',
            '',
            '### Contact',
            '',
            '- Formulaire : '.SiteProfile::url('/contact').'#formulaire',
            '- Email : '.SiteProfile::EMAIL,
            '- Téléphones : '.implode(' · ', SiteProfile::PHONES),
            '',
            '## Pages',
            '',
        ];

        foreach (PublicContent::sitePages() as $page) {
            $lines[] = '- ['.$page['title'].']('.$page['markdown'].'): '.$page['description'];
        }

        $lines[] = '';
        $lines[] = '## Formations';
        $lines[] = '';

        if ($trainings->isEmpty()) {
            $lines[] = 'Le catalogue est en cours de mise à jour.';
        } else {
            foreach ($trainings as $training) {
                $lines[] = $this->trainingLine($training);
            }
        }

        $lines[] = '';
        $lines[] = '## Partenaires';
        $lines[] = '';

        if ($partners->isEmpty()) {
            $lines[] = 'Le réseau de partenaires se construit.';
        } else {
            foreach ($partners as $partner) {
                $name = PublicContent::oneLine((string) ($partner->name ?? '')) ?: 'Partenaire';
                $description = PublicContent::oneLine(PublicContent::plainText($partner->description));
                $website = trim((string) ($partner->website ?? ''));

                if ($website !== '' && ! preg_match('~^https?://~i', $website)) {
                    $website = 'https://'.$website;
                }

                $line = $website !== ''
                    ? '- ['.$name.']('.$website.')'
                    : '- **'.$name.'**';

                if ($description !== '') {
                    $line .= ': '.$description;
                }

                $lines[] = $line;
            }
        }

        $lines[] = '';
        $lines[] = '## Profils';
        $lines[] = '';

        foreach (SiteProfile::sameAs() as $profile) {
            $label = str_contains($profile, 'linkedin.com') ? 'LinkedIn' : 'GoAfricaOnline';
            $lines[] = '- ['.$label.']('.$profile.')';
        }

        $lines[] = '';
        $lines[] = '## Ressources pour agents';
        $lines[] = '';
        $lines[] = '- [Sitemap]('.SiteProfile::url('/sitemap.xml').'): liste des pages indexables';
        $lines[] = '- [Markdown de l\'accueil]('.SiteProfile::url('/index.md').'): version Markdown de la page d\'accueil';
        $lines[] = '- [Serveur MCP]('.SiteProfile::url('/mcp').'): point d\'entrée JSON-RPC en lecture seule';
        $lines[] = '- [Carte du serveur MCP]('.SiteProfile::url('/mcp/server-card').'): métadonnées de connexion MCP';
        $lines[] = '- [llms.txt]('.SiteProfile::url('/llms.txt').'): ce fichier';

        return $this->finish($lines);
    }

    private function trainingLine(Training $training): string
    {
        $line = '- ['.PublicContent::oneLine($training->title).']('.SiteProfile::url('/formations/'.rawurlencode((string) $training->slug)).')';
        $description = PublicContent::oneLine(PublicContent::trainingDescription($training, 180));

        if ($description !== '') {
            $line .= ': '.$description;
        }

        $price = $this->priceLabel($training);

        if ($price !== null) {
            $line .= ' (tarif : '.$price.')';
        }

        return $line;
    }

    private function priceLabel(Training $training): ?string
    {
        $price = (float) $training->price;

        if ($price <= 0) {
            return null;
        }

        return number_format($price, 0, ',', ' ').' FCFA';
    }

    private function finish(array $lines): string
    {
        return rtrim(implode("\n", $lines))."\n";
    }
}
