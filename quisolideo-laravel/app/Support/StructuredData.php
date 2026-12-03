<?php

namespace App\Support;

use App\Models\Training;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StructuredData
{
    public function forRequest(Request $request, string $title, string $description): array
    {
        $route = (string) ($request->route()?->getName() ?? '');
        $path = $request->path();
        $url = SiteProfile::url($path === '/' ? '/' : '/'.$path);

        $graph = [
            SiteProfile::organization(),
            SiteProfile::website(),
        ];

        $pageType = 'WebPage';
        $mainEntity = null;

        if ($route === 'home') {
            $services = $this->services();
            $graph[] = $services;
            $mainEntity = ['@id' => $services['@id']];
        } elseif ($route === 'about') {
            $pageType = 'AboutPage';
            $mainEntity = ['@id' => SiteProfile::organizationId()];
        } elseif ($route === 'contact') {
            $pageType = 'ContactPage';
            $mainEntity = ['@id' => SiteProfile::organizationId()];
        } elseif ($route === 'trainings.index') {
            $pageType = 'CollectionPage';
            $courses = $this->courses();

            foreach ($courses as $course) {
                $graph[] = $course;
            }

            $list = $this->courseList($courses);
            $graph[] = $list;
            $mainEntity = ['@id' => $list['@id']];
        } elseif ($route === 'trainings.show') {
            $training = Training::query()
                ->where('slug', (string) $request->route('slug'))
                ->first();

            if ($training) {
                $course = $this->course($training);
                $graph[] = $course;
                $mainEntity = ['@id' => $course['@id']];
            }
        } elseif ($route === 'partners.index') {
            $pageType = 'CollectionPage';
        }

        $page = [
            '@type' => $pageType,
            '@id' => $url.'#webpage',
            'url' => $url,
            'name' => $title,
            'description' => $description,
            'isPartOf' => ['@id' => SiteProfile::websiteId()],
            'about' => ['@id' => SiteProfile::organizationId()],
            'inLanguage' => 'fr',
        ];

        if ($mainEntity !== null) {
            $page['mainEntity'] = $mainEntity;
        }

        $graph[] = $page;

        if ($route !== '' && $route !== 'home') {
            $graph[] = $this->breadcrumb($route, $url, $title);
        }

        return [
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ];
    }

    private function services(): array
    {
        $services = [
            [
                'name' => 'Formation et insertion des jeunes',
                'description' => "Des parcours qualifiants, des stages et un accompagnement personnalisé jusqu'à l'emploi.",
                'url' => SiteProfile::url('/formations'),
            ],
            [
                'name' => 'Programmes LIME / EQD',
                'description' => "Employabilité, incubation de projets et renforcement des capacités, avec un suivi concret.",
                'url' => SiteProfile::url('/formations#lime-programme'),
            ],
            [
                'name' => 'Conception graphique et PAO',
                'description' => 'Création et mise en page de supports visuels pour valoriser les idées, les marques et les produits.',
                'url' => SiteProfile::url('/contact'),
            ],
            [
                'name' => 'Imprimerie offset',
                'description' => "Travaux d'impression pour les volumes importants : entreprises, institutions et organisations.",
                'url' => SiteProfile::url('/contact'),
            ],
            [
                'name' => 'Imprimerie numérique',
                'description' => 'Supports imprimés de qualité pour les petites et moyennes séries, avec des délais maîtrisés.',
                'url' => SiteProfile::url('/contact'),
            ],
            [
                'name' => 'Reprographie et reliure',
                'description' => 'Reproduction, assemblage et finition de documents pour les besoins administratifs et pédagogiques.',
                'url' => SiteProfile::url('/contact'),
            ],
        ];

        $items = [];

        foreach ($services as $index => $service) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'Service',
                    '@id' => SiteProfile::url('/').'#service-'.($index + 1),
                    'name' => $service['name'],
                    'description' => $service['description'],
                    'provider' => ['@id' => SiteProfile::organizationId()],
                    'areaServed' => ['@type' => 'Country', 'name' => 'Bénin'],
                    'url' => $service['url'],
                ],
            ];
        }

        return [
            '@type' => 'ItemList',
            '@id' => SiteProfile::url('/').'#services',
            'name' => "Domaines d'intervention",
            'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
            'itemListElement' => $items,
        ];
    }

    private function courses(): array
    {
        $courses = [];

        foreach (PublicContent::trainings() as $training) {
            $courses[] = $this->course($training);
        }

        $courses[] = $this->edbaCourse();

        return $courses;
    }

    private function course(Training $training): array
    {
        $url = SiteProfile::url('/formations/'.rawurlencode((string) $training->slug));
        $description = PublicContent::trainingDescription($training, 300);

        $course = [
            '@type' => 'Course',
            '@id' => $url.'#course',
            'name' => $training->title,
            'description' => $description,
            'url' => $url,
            'provider' => ['@id' => SiteProfile::organizationId()],
            'inLanguage' => 'fr',
        ];

        $image = PublicContent::trainingImage($training);

        if ($image !== null) {
            $course['image'] = $image;
        }

        if ((float) $training->price > 0) {
            $course['offers'] = [
                '@type' => 'Offer',
                'url' => $url,
                'price' => (string) $training->price,
                'priceCurrency' => 'XOF',
                'availability' => 'https://schema.org/InStock',
                'category' => 'Formation professionnelle',
            ];
        }

        return $course;
    }

    private function edbaCourse(): array
    {
        $url = SiteProfile::url('/formations?tab=edba');

        return [
            '@type' => 'Course',
            '@id' => $url.'#edba',
            'name' => 'Executive Doctorate in Business Administration (EDBA)',
            'description' => "Doctorat des dirigeants et experts de haut niveau, niveau BAC+8, en partenariat avec l'Académie des Sciences du Management de Paris (ASMP).",
            'url' => $url,
            'provider' => [
                ['@id' => SiteProfile::organizationId()],
                [
                    '@type' => 'EducationalOrganization',
                    'name' => 'Académie des Sciences du Management de Paris (ASMP)',
                ],
            ],
            'inLanguage' => 'fr',
        ];
    }

    private function courseList(array $courses): array
    {
        $items = [];

        foreach ($courses as $index => $course) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => ['@id' => $course['@id']],
            ];
        }

        return [
            '@type' => 'ItemList',
            '@id' => SiteProfile::url('/formations').'#courses',
            'name' => 'Formations et programmes',
            'itemListOrder' => 'https://schema.org/ItemListOrderAscending',
            'itemListElement' => $items,
        ];
    }

    private function breadcrumb(string $route, string $url, string $title): array
    {
        $items = [
            ['name' => 'Accueil', 'item' => SiteProfile::url('/')],
        ];

        if ($route === 'trainings.show') {
            $items[] = ['name' => 'Formations', 'item' => SiteProfile::url('/formations')];
        }

        $items[] = ['name' => $title, 'item' => $url];

        $list = [];

        foreach ($items as $index => $item) {
            $list[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['item'],
            ];
        }

        return [
            '@type' => 'BreadcrumbList',
            '@id' => $url.'#breadcrumb',
            'itemListElement' => $list,
        ];
    }
}
