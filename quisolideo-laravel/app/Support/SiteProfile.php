<?php

namespace App\Support;

class SiteProfile
{
    public const NAME = 'Éditions Qui Soli Deo';

    public const EMAIL = 'contact@quisolideo.com';

    public const PHONES = [
        '+229 01 97 34 00 20',
        '+229 01 44 25 54 72',
    ];

    public const DESCRIPTION = "Maison béninoise d'édition, d'imprimerie et de formation professionnelle : parcours qualifiants, insertion des jeunes, programmes LIME / EQD et Executive DBA avec l'ASMP-France.";

    public const MCP_NAME = 'com.quisolideo/site';

    public const MCP_VERSION = '1.0.0';

    /**
     * URL canonique du site. On s'appuie sur APP_URL pour éviter de propager
     * un host www ou une variante de domaine dans les données structurées.
     */
    public static function url(string $path = ''): string
    {
        $base = rtrim((string) config('app.url'), '/');

        if ($base === '') {
            $base = rtrim(url('/'), '/');
        }

        if ($path === '') {
            return $base;
        }

        if ($path === '/') {
            return $base.'/';
        }

        return $base.'/'.ltrim($path, '/');
    }

    public static function organizationId(): string
    {
        return self::url('/').'#organization';
    }

    public static function websiteId(): string
    {
        return self::url('/').'#website';
    }

    /**
     * Profils publics réels de l'entreprise (annuaire et réseau professionnel).
     * Aucun autre profil social n'est publié à ce jour.
     */
    public static function sameAs(): array
    {
        return [
            'https://www.linkedin.com/company/editions-qui-soli-deo',
            'https://www.goafricaonline.com/bj/579783-editions-qui-soli-deo-imprimeries-cotonou-benin',
        ];
    }

    public static function knowsAbout(): array
    {
        return [
            'Formation professionnelle',
            'Insertion professionnelle des jeunes',
            'Programmes LIME / EQD',
            'Entrepreneuriat',
            'Executive Doctorate in Business Administration (EDBA)',
            'Édition',
            'Imprimerie offset',
            'Imprimerie numérique',
            'Conception graphique et PAO',
            'Reprographie et reliure',
        ];
    }

    public static function organization(): array
    {
        $organization = [
            '@type' => 'Organization',
            'additionalType' => 'https://schema.org/EducationalOrganization',
            '@id' => self::organizationId(),
            'name' => self::NAME,
            'alternateName' => 'Qui Soli Deo',
            'url' => self::url('/'),
            'logo' => [
                '@type' => 'ImageObject',
                'url' => self::url('/assets/quisolideo-logo.png'),
                'width' => 256,
                'height' => 256,
            ],
            'image' => self::url('/assets/accueil.jpg'),
            'description' => self::DESCRIPTION,
            'slogan' => 'Former, insérer, accompagner',
            'email' => self::EMAIL,
            'telephone' => self::PHONES[0],
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'BJ',
            ],
            'areaServed' => [
                ['@type' => 'Country', 'name' => 'Bénin'],
                ['@type' => 'Place', 'name' => "Afrique de l'Ouest"],
            ],
            'knowsAbout' => self::knowsAbout(),
            'knowsLanguage' => ['fr'],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'email' => self::EMAIL,
                    'telephone' => self::PHONES[0],
                    'availableLanguage' => ['fr'],
                    'areaServed' => 'BJ',
                ],
                [
                    '@type' => 'ContactPoint',
                    'contactType' => 'customer service',
                    'email' => self::EMAIL,
                    'telephone' => self::PHONES[1],
                    'availableLanguage' => ['fr'],
                    'areaServed' => 'BJ',
                ],
            ],
            'employee' => [
                '@type' => 'Person',
                '@id' => self::url('/a-propos').'#direction',
                'name' => 'Dr Jesutin Herman HOUNKPONOU',
                'jobTitle' => 'Président-Directeur Général',
                'image' => self::url('/assets/pdg.jpg'),
                'worksFor' => ['@id' => self::organizationId()],
            ],
        ];

        $sameAs = self::sameAs();

        if ($sameAs !== []) {
            $organization['sameAs'] = $sameAs;
        }

        return $organization;
    }

    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => self::websiteId(),
            'url' => self::url('/'),
            'name' => self::NAME,
            'description' => self::DESCRIPTION,
            'inLanguage' => 'fr',
            'publisher' => ['@id' => self::organizationId()],
        ];
    }
}
