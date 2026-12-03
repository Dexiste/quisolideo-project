<?php

namespace App\Support;

use App\Models\Partner;
use App\Models\Training;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PublicContent
{
    public static function trainings(int $limit = 50): Collection
    {
        return Training::query()->latest()->take($limit)->get();
    }

    public static function partners(): Collection
    {
        return Partner::query()->orderBy('created_at', 'desc')->get();
    }

    public static function sitePages(): array
    {
        return [
            [
                'title' => 'Accueil',
                'url' => SiteProfile::url('/'),
                'markdown' => SiteProfile::url('/index.md'),
                'description' => 'Présentation des Éditions Qui Soli Deo, de leurs formations et de leurs métiers.',
            ],
            [
                'title' => 'À propos',
                'url' => SiteProfile::url('/a-propos'),
                'markdown' => SiteProfile::url('/a-propos.md'),
                'description' => "Histoire, mission, direction et domaines d'intervention.",
            ],
            [
                'title' => 'Formations',
                'url' => SiteProfile::url('/formations'),
                'markdown' => SiteProfile::url('/formations.md'),
                'description' => 'Catalogue des formations, programmes LIME / EQD et Executive DBA.',
            ],
            [
                'title' => 'Partenaires',
                'url' => SiteProfile::url('/partners'),
                'markdown' => SiteProfile::url('/partners.md'),
                'description' => 'Partenaires et réseau des Éditions Qui Soli Deo.',
            ],
            [
                'title' => 'Contact',
                'url' => SiteProfile::url('/contact'),
                'markdown' => SiteProfile::url('/contact.md'),
                'description' => 'Coordonnées et formulaire de contact.',
            ],
            [
                'title' => 'Mentions légales',
                'url' => SiteProfile::url('/mentions'),
                'markdown' => SiteProfile::url('/mentions.md'),
                'description' => "Informations légales relatives au site.",
            ],
            [
                'title' => 'Politique de confidentialité',
                'url' => SiteProfile::url('/politique'),
                'markdown' => SiteProfile::url('/politique.md'),
                'description' => 'Données collectées, finalités et droits des utilisateurs.',
            ],
        ];
    }

    public static function siteInformation(): array
    {
        return [
            'name' => SiteProfile::NAME,
            'description' => SiteProfile::DESCRIPTION,
            'url' => SiteProfile::url('/'),
            'email' => SiteProfile::EMAIL,
            'phones' => SiteProfile::PHONES,
            'country' => 'Bénin',
            'languages' => ['fr'],
            'pages' => self::sitePages(),
            'formations_url' => SiteProfile::url('/formations'),
            'contact_url' => SiteProfile::url('/contact'),
            'llms_txt' => SiteProfile::url('/llms.txt'),
            'sitemap' => SiteProfile::url('/sitemap.xml'),
            'mcp' => SiteProfile::url('/mcp'),
            'same_as' => SiteProfile::sameAs(),
        ];
    }

    public static function plainText(?string $html, int $limit = 0): string
    {
        $text = (string) $html;

        // Les scripts et styles ne doivent jamais se retrouver dans un rendu texte.
        $text = preg_replace('#<(script|style)\b[^>]*>.*?</\1>#is', '', $text) ?? $text;
        $text = preg_replace('#<(br|/p|/div|/li|/h[1-6]|/tr)[^>]*>#i', "\n", $text) ?? $text;
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[ \t]+/u', ' ', $text) ?? $text;
        $text = preg_replace("/\n\s*\n\s*\n+/u", "\n\n", $text) ?? $text;
        $text = trim($text);

        if ($limit > 0 && $text !== '') {
            $text = Str::limit($text, $limit);
        }

        return $text;
    }

    public static function trainingDescription(Training $training, int $limit = 0): string
    {
        $text = self::plainText($training->short_description ?: $training->content, $limit);

        if ($text === '') {
            $text = 'Formation proposée par les Éditions Qui Soli Deo au Bénin.';
        }

        return $text;
    }

    public static function trainingImage(Training $training): ?string
    {
        $candidates = [];

        if (filled($training->image)) {
            $candidates[] = (string) $training->image;
        }

        $candidates[] = 'assets/trainings/'.$training->slug.'.webp';
        $candidates[] = 'assets/covers/'.$training->slug.'.svg';

        foreach ($candidates as $candidate) {
            if (preg_match('#^https?://#i', $candidate)) {
                return $candidate;
            }

            $path = ltrim($candidate, '/');

            if (is_file(public_path($path))) {
                return SiteProfile::url('/'.$path);
            }
        }

        return null;
    }

    public static function trainingData(Training $training): array
    {
        $slug = (string) $training->slug;
        $price = (float) $training->price;
        $seats = (int) $training->seats;

        return [
            'title' => $training->title,
            'slug' => $slug,
            'url' => SiteProfile::url('/formations/'.rawurlencode($slug)),
            'description' => self::trainingDescription($training),
            'price_fcfa' => $price > 0 ? $price : null,
            'seats' => $seats > 0 ? $seats : null,
            'registration_url' => SiteProfile::url('/formations/'.rawurlencode($slug).'/inscription'),
            'type' => Str::startsWith($slug, 'lime-eqd-') ? 'programme_lime_eqd' : 'formation',
            'image' => self::trainingImage($training),
        ];
    }

    public static function oneLine(?string $text): string
    {
        $text = trim((string) $text);

        return preg_replace('/\s+/u', ' ', $text) ?? $text;
    }
}
