<?php

namespace App\Http\Middleware;

use App\Support\MarkdownPages;
use App\Support\SiteProfile;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AgentDiscovery
{
    private const MARKDOWN_ROUTES = [
        'home' => 'home',
        'about' => 'about',
        'trainings.index' => 'trainings',
        'trainings.show' => 'training',
        'partners.index' => 'partners',
        'contact' => 'contact',
        'mentions' => 'mentions',
        'politique' => 'politique',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! in_array($request->getMethod(), ['GET', 'HEAD'], true) || $request->is('admin') || $request->is('admin/*')) {
            return $response;
        }

        if ($response->getStatusCode() !== 200 || $response instanceof StreamedResponse) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type');

        if (! str_contains($contentType, 'text/html') && ! str_contains($contentType, 'text/markdown')) {
            return $response;
        }

        $route = (string) ($request->route()?->getName() ?? '');
        $markdownRoute = self::MARKDOWN_ROUTES[$route] ?? null;

        $this->addVary($response, 'Accept');

        if ($markdownRoute !== null && $this->wantsMarkdown($request)) {
            $markdown = $this->markdownFor($markdownRoute, $request);

            if ($markdown !== null) {
                $response->setContent($markdown);
                $response->headers->set('Content-Type', 'text/markdown; charset=utf-8');
                $response->headers->set('Cache-Control', 'public, max-age=300');
                $response->headers->remove('Content-Length');
            }
        }

        $this->addLinkHeaders($response, $request, $markdownRoute !== null);

        return $response;
    }

    private function wantsMarkdown(Request $request): bool
    {
        return str_contains(
            strtolower((string) $request->header('Accept', '')),
            'text/markdown'
        );
    }

    private function markdownFor(string $route, Request $request): ?string
    {
        try {
            $pages = app(MarkdownPages::class);

            return match ($route) {
                'home' => $pages->home(),
                'about' => $pages->about(),
                'trainings' => $pages->trainings(),
                'training' => $pages->training((string) $request->route('slug')),
                'partners' => $pages->partners(),
                'contact' => $pages->contact(),
                'mentions' => $pages->mentions(),
                'politique' => $pages->politique(),
                default => null,
            };
        } catch (\Throwable $e) {
            Log::warning('Négociation Markdown impossible : '.$e->getMessage());

            return null;
        }
    }

    private function addVary(Response $response, string $value): void
    {
        $current = (string) $response->headers->get('Vary');

        if ($current === '') {
            $response->headers->set('Vary', $value);

            return;
        }

        $values = array_map('trim', explode(',', $current));

        if (! in_array($value, $values, true)) {
            $response->headers->set('Vary', $current.', '.$value);
        }
    }

    private function addLinkHeaders(Response $response, Request $request, bool $hasMarkdown): void
    {
        $links = [
            '<'.SiteProfile::url('/llms.txt').'>; rel="describedby"; type="text/plain"; title="Site index for LLMs"',
            '<'.SiteProfile::url('/sitemap.xml').'>; rel="sitemap"; type="application/xml"',
            '<'.SiteProfile::url('/mcp/server-card').'>; rel="service-desc"; type="application/mcp-server-card+json"; title="MCP Server Card"',
        ];

        if ($hasMarkdown) {
            $links[] = '<'.$this->markdownUrl($request).'>; rel="alternate"; type="text/markdown"; title="Markdown version"';
        }

        $current = (string) $response->headers->get('Link');
        $value = implode(', ', $links);

        $response->headers->set('Link', $current !== '' ? $current.', '.$value : $value);
    }

    private function markdownUrl(Request $request): string
    {
        $route = (string) ($request->route()?->getName() ?? '');

        if ($route === 'trainings.show') {
            return SiteProfile::url('/formations/'.rawurlencode((string) $request->route('slug')).'.md');
        }

        return match ($route) {
            'home' => SiteProfile::url('/index.md'),
            'about' => SiteProfile::url('/a-propos.md'),
            'trainings.index' => SiteProfile::url('/formations.md'),
            'partners.index' => SiteProfile::url('/partners.md'),
            'contact' => SiteProfile::url('/contact.md'),
            'mentions' => SiteProfile::url('/mentions.md'),
            'politique' => SiteProfile::url('/politique.md'),
            default => SiteProfile::url('/index.md'),
        };
    }
}
