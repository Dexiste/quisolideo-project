<?php

namespace App\Http\Controllers;

use App\Support\MarkdownPages;
use App\Support\PublicContent;
use App\Support\SiteProfile;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class AgentController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [
            ['loc' => SiteProfile::url('/'), 'lastmod' => $this->viewLastmod('home'), 'priority' => '1.0'],
            ['loc' => SiteProfile::url('/a-propos'), 'lastmod' => $this->viewLastmod('about'), 'priority' => '0.8'],
            ['loc' => SiteProfile::url('/formations'), 'lastmod' => $this->viewLastmod('trainings.index'), 'priority' => '0.9'],
            ['loc' => SiteProfile::url('/formations?tab=edba'), 'lastmod' => $this->viewLastmod('trainings.index'), 'priority' => '0.8'],
            ['loc' => SiteProfile::url('/partners'), 'lastmod' => $this->viewLastmod('partners.index'), 'priority' => '0.7'],
            ['loc' => SiteProfile::url('/contact'), 'lastmod' => $this->viewLastmod('contact'), 'priority' => '0.7'],
            ['loc' => SiteProfile::url('/mentions'), 'lastmod' => $this->viewLastmod('mentions'), 'priority' => '0.3'],
            ['loc' => SiteProfile::url('/politique'), 'lastmod' => $this->viewLastmod('politique'), 'priority' => '0.3'],
            ['loc' => SiteProfile::url('/galerie'), 'lastmod' => $this->viewLastmod('galerie'), 'priority' => '0.5'],
        ];

        try {
            foreach (PublicContent::trainings() as $training) {
                $urls[] = [
                    'loc' => SiteProfile::url('/formations/'.rawurlencode((string) $training->slug)),
                    'lastmod' => $training->updated_at?->toAtomString(),
                    'priority' => '0.6',
                ];
            }
        } catch (\Throwable $e) {
            Log::warning('Sitemap : chargement des formations impossible : '.$e->getMessage());
        }

        $xml = view('agent.sitemap', compact('urls'))->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function llms(): Response
    {
        try {
            $content = app(MarkdownPages::class)->llms();
        } catch (\Throwable $e) {
            Log::warning('llms.txt : génération impossible : '.$e->getMessage());
            $content = "# ".SiteProfile::NAME."\n\n> ".SiteProfile::DESCRIPTION."\n\n- ".SiteProfile::url('/')."\n";
        }

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function markdownHome(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->home());
    }

    public function markdownAbout(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->about());
    }

    public function markdownTrainings(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->trainings());
    }

    public function markdownTraining(string $slug): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->training($slug));
    }

    public function markdownPartners(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->partners());
    }

    public function markdownContact(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->contact());
    }

    public function markdownMentions(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->mentions());
    }

    public function markdownPolitique(): Response
    {
        return $this->markdownResponse(app(MarkdownPages::class)->politique());
    }

    private function markdownResponse(string $content): Response
    {
        return response($content, 200, [
            'Content-Type' => 'text/markdown; charset=utf-8',
            'Vary' => 'Accept',
            'Cache-Control' => 'public, max-age=300',
        ]);
    }

    private function viewLastmod(string $view): ?string
    {
        $path = resource_path('views/'.str_replace('.', '/', $view).'.blade.php');

        if (! is_file($path)) {
            return null;
        }

        return gmdate('c', filemtime($path));
    }
}
