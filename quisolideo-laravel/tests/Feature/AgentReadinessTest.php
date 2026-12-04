<?php

namespace Tests\Feature;

use App\Models\Training;
use App\Support\SiteProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentReadinessTest extends TestCase
{
    use RefreshDatabase;

    private function seedTraining(): Training
    {
        return Training::create([
            'title' => 'Imprimerie offset',
            'slug' => 'imprimerie-offset',
            'short_description' => "Formation pratique aux techniques de l'imprimerie offset.",
            'content' => 'Programme en atelier : préparation, calage et contrôle qualité.',
            'seats' => 12,
            'price' => 150000,
        ]);
    }

    public function test_robots_txt_declares_content_signal_sitemap_and_admin_rules(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));

        $this->assertIsString($robots);
        $this->assertStringContainsString('Content-Signal: search=yes, ai-train=no', $robots);
        $this->assertStringContainsString('Sitemap: https://quisolideo.com/sitemap.xml', $robots);
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('Disallow: /admin/', $robots);
    }

    public function test_sitemap_lists_static_pages_and_trainings_with_lastmod(): void
    {
        $this->seedTraining();

        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', (string) $response->headers->get('Content-Type'));
        $response->assertSee('<loc>'.SiteProfile::url('/').'</loc>', false);
        $response->assertSee('<loc>'.SiteProfile::url('/formations/imprimerie-offset').'</loc>', false);
        $response->assertSee('<loc>'.SiteProfile::url('/galerie').'</loc>', false);
        $response->assertSee('<lastmod>', false);
    }

    public function test_llms_txt_is_well_formed_and_lists_key_resources(): void
    {
        $this->seedTraining();

        $response = $this->get('/llms.txt');

        $response->assertOk();
        $this->assertStringStartsWith('text/plain', (string) $response->headers->get('Content-Type'));
        $response->assertSee('# '.SiteProfile::NAME, false);
        $response->assertSee('## Pages', false);
        $response->assertSee(SiteProfile::url('/sitemap.xml'), false);
        $response->assertSee(SiteProfile::url('/mcp'), false);
        $response->assertSee('imprimerie-offset', false);
    }

    public function test_markdown_versions_are_served_for_public_pages(): void
    {
        $this->seedTraining();

        $paths = [
            '/index.md',
            '/a-propos.md',
            '/formations.md',
            '/partners.md',
            '/contact.md',
            '/mentions.md',
            '/politique.md',
            '/formations/imprimerie-offset.md',
        ];

        foreach ($paths as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $this->assertStringStartsWith('text/markdown', (string) $response->headers->get('Content-Type'), $path);
        }
    }

    public function test_markdown_is_negotiated_with_the_accept_header(): void
    {
        $markdown = $this->withHeader('Accept', 'text/markdown')->get('/');

        $markdown->assertOk();
        $this->assertStringStartsWith('text/markdown', (string) $markdown->headers->get('Content-Type'));
        $markdown->assertSee('# '.SiteProfile::NAME, false);

        $html = $this->withHeader('Accept', 'text/html')->get('/');

        $html->assertOk();
        $this->assertStringStartsWith('text/html', (string) $html->headers->get('Content-Type'));

        // Un navigateur accepte HTML et Markdown : HTML doit gagner.
        $browser = $this->withHeader(
            'Accept',
            'text/html,application/xhtml+xml,application/xml;q=0.9,text/markdown;q=0.8,*/*;q=0.7'
        )->get('/');

        $browser->assertOk();
        $this->assertStringStartsWith('text/html', (string) $browser->headers->get('Content-Type'));
        $browser->assertSee('<html', false);

        $wildcard = $this->withHeader('Accept', '*/*')->get('/');

        $wildcard->assertOk();
        $this->assertStringStartsWith('text/html', (string) $wildcard->headers->get('Content-Type'));

        // Markdown explicitement préféré à HTML.
        $preferred = $this->withHeader('Accept', 'text/markdown, text/html;q=0.8')->get('/');

        $preferred->assertOk();
        $this->assertStringStartsWith('text/markdown', (string) $preferred->headers->get('Content-Type'));
    }

    public function test_html_responses_advertise_discovery_resources_via_link_headers(): void
    {
        $response = $this->get('/');
        $response->assertOk();

        $link = (string) $response->headers->get('Link');

        $this->assertStringContainsString('rel="describedby"', $link);
        $this->assertStringContainsString('/llms.txt', $link);
        $this->assertStringContainsString('rel="sitemap"', $link);
        $this->assertStringContainsString('/sitemap.xml', $link);
        $this->assertStringContainsString('rel="alternate"', $link);
        $this->assertStringContainsString('/index.md', $link);
        $this->assertStringContainsString('rel="service-desc"', $link);
        $this->assertStringContainsString('/mcp/server-card', $link);
        $this->assertStringContainsString('application/mcp-server-card+json', $link);
        $this->assertStringContainsString('Accept', (string) $response->headers->get('Vary'));
    }

    public function test_head_requests_also_expose_discovery_headers(): void
    {
        $response = $this->head('/');

        $response->assertOk();

        $link = (string) $response->headers->get('Link');

        $this->assertStringContainsString('rel="describedby"', $link);
        $this->assertStringContainsString('/llms.txt', $link);
        $this->assertStringContainsString('rel="service-desc"', $link);
        $this->assertStringContainsString('/mcp/server-card', $link);
        $this->assertStringContainsString('Accept', (string) $response->headers->get('Vary'));
    }

    public function test_home_page_exposes_organization_website_and_services_json_ld(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Organization"', false);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"Service"', false);
        $response->assertSee('"sameAs"', false);
        $response->assertSee('linkedin.com/company/editions-qui-soli-deo', false);
        $response->assertSee('goafricaonline.com', false);
    }

    public function test_formations_page_exposes_course_schema(): void
    {
        $this->seedTraining();

        $response = $this->get('/formations');

        $response->assertOk();
        $response->assertSee('"@type":"Course"', false);
        $response->assertSee('"@type":"ItemList"', false);
        $response->assertSee('imprimerie-offset', false);
    }

    public function test_pages_expose_webmcp_tools_and_annotated_contact_form(): void
    {
        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('document.modelContext', false);
        $home->assertSee('navigator.modelContext', false);
        $home->assertSee('registerTool', false);
        $home->assertSee('provideContext', false);
        $home->assertSee('open_formations', false);
        $home->assertSee('toolname="subscribe_newsletter"', false);
        $home->assertSee('toolparamdescription="Adresse email qui recevra la newsletter."', false);

        $contact = $this->get('/contact');
        $contact->assertOk();
        $contact->assertSee('toolname="send_contact_message"', false);
        $contact->assertSee('tooldescription=', false);
        $contact->assertSee('toolparamdescription=', false);
    }

    public function test_about_and_terms_aliases_redirect_to_french_pages(): void
    {
        $this->get('/about')->assertRedirect('/a-propos');
        $this->get('/terms')->assertRedirect('/mentions');
    }

    public function test_no_storefront_routes_are_exposed(): void
    {
        $this->get('/boutique')->assertNotFound();
        $this->get('/boutique/panier')->assertNotFound();
        $this->get('/admin/boutique')->assertNotFound();
    }

    public function test_agent_routes_do_not_start_sessions_or_set_cookies(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $this->assertSame([], $sitemap->headers->getCookies());

        $mcp = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'ping',
        ]);
        $mcp->assertOk();
        $this->assertSame([], $mcp->headers->getCookies());
    }

    public function test_mcp_initialize_handshake_negotiates_a_supported_protocol(): void
    {
        $response = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 1,
            'method' => 'initialize',
            'params' => [
                'protocolVersion' => '2025-06-18',
                'capabilities' => (object) [],
                'clientInfo' => ['name' => 'test', 'version' => '1.0'],
            ],
        ]);

        $response->assertOk();
        $response->assertJsonPath('jsonrpc', '2.0');
        $response->assertJsonPath('id', 1);
        $response->assertJsonPath('result.protocolVersion', '2025-06-18');
        $response->assertJsonPath('result.serverInfo.name', SiteProfile::MCP_NAME);
        $response->assertJsonPath('result.capabilities.tools.listChanged', false);
    }

    public function test_mcp_lists_tools_and_returns_formations(): void
    {
        $this->seedTraining();

        $list = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 2,
            'method' => 'tools/list',
        ]);

        $list->assertOk();
        $list->assertJsonCount(4, 'result.tools');
        $list->assertJsonPath('result.tools.0.name', 'get_site_information');

        $call = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 3,
            'method' => 'tools/call',
            'params' => [
                'name' => 'list_formations',
                'arguments' => ['limit' => 10],
            ],
        ]);

        $call->assertOk();
        $call->assertJsonPath('result.isError', false);
        $this->assertStringContainsString('imprimerie-offset', (string) $call->json('result.content.0.text'));
    }

    public function test_mcp_rejects_unknown_methods_with_a_json_rpc_error(): void
    {
        $response = $this->postJson('/mcp', [
            'jsonrpc' => '2.0',
            'id' => 4,
            'method' => 'unknown/method',
        ]);

        $response->assertOk();
        $response->assertJsonPath('error.code', -32601);
    }

    public function test_mcp_server_cards_and_ai_catalog_are_published(): void
    {
        $schema = 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json';

        $legacy = $this->get('/.well-known/mcp/server-card.json');
        $legacy->assertOk();
        $legacy->assertJsonPath('$schema', $schema);
        $legacy->assertJsonPath('name', SiteProfile::MCP_NAME);
        $legacy->assertJsonPath('serverInfo.name', SiteProfile::MCP_NAME);
        $legacy->assertJsonPath('transport.type', 'streamable-http');

        $card = $this->get('/.well-known/mcp.json');
        $card->assertOk();
        $card->assertJsonPath('$schema', $schema);
        $card->assertJsonPath('name', SiteProfile::MCP_NAME);
        $card->assertJsonPath('remotes.0.type', 'streamable-http');
        $card->assertJsonPath('remotes.0.url', SiteProfile::url('/mcp'));

        $canonical = $this->get('/mcp/server-card');
        $canonical->assertOk();
        $this->assertStringStartsWith('application/mcp-server-card+json', (string) $canonical->headers->get('Content-Type'));
        $canonical->assertJsonPath('name', SiteProfile::MCP_NAME);

        $catalog = $this->get('/.well-known/ai-catalog.json');
        $catalog->assertOk();
        $this->assertStringStartsWith('application/ai-catalog+json', (string) $catalog->headers->get('Content-Type'));
        $catalog->assertJsonPath('entries.0.type', 'application/mcp-server-card+json');
        $catalog->assertJsonPath('entries.0.url', SiteProfile::url('/mcp/server-card'));
    }

    public function test_mcp_card_supports_etag_revalidation(): void
    {
        $first = $this->get('/.well-known/mcp.json');
        $first->assertOk();

        $etag = (string) $first->headers->get('ETag');
        $this->assertNotSame('', $etag);

        $second = $this->withHeader('If-None-Match', $etag)->get('/.well-known/mcp.json');
        $second->assertStatus(304);
    }
}
