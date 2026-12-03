<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Support\PublicContent;
use App\Support\SiteProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class McpController extends Controller
{
    private const PROTOCOL_VERSIONS = [
        '2025-11-25',
        '2025-06-18',
        '2025-03-26',
        '2024-11-05',
    ];

    private const LATEST_PROTOCOL = '2025-11-25';

    private const CARD_DESCRIPTION = 'Découvrir les formations et les coordonnées des Éditions Qui Soli Deo.';

    public function handle(Request $request): JsonResponse|Response
    {
        if (! $request->isJson()) {
            return $this->rpcError(null, -32600, 'Le corps de la requête doit être en application/json.', 415);
        }

        $payload = $request->json()->all();

        if (! is_array($payload) || $payload === [] || array_is_list($payload)) {
            return $this->rpcError(null, -32700, 'Corps JSON invalide.');
        }

        $method = $payload['method'] ?? null;

        if (! is_string($method) || $method === '') {
            return $this->rpcError($payload['id'] ?? null, -32600, 'Requête JSON-RPC invalide.');
        }

        // Les notifications n'attendent pas de réponse JSON-RPC.
        if (! array_key_exists('id', $payload)) {
            return response()->noContent(202, $this->rpcHeaders());
        }

        $id = $payload['id'];
        $params = $payload['params'] ?? [];

        if (! is_array($params)) {
            $params = [];
        }

        try {
            $result = match ($method) {
                'initialize' => $this->initialize($params),
                'ping' => (object) [],
                'tools/list' => ['tools' => $this->tools()],
                'tools/call' => $this->callTool($params),
                default => null,
            };

            if ($result === null) {
                return $this->rpcError($id, -32601, 'Méthode inconnue : '.$method);
            }

            return $this->rpcResult($id, $result);
        } catch (\InvalidArgumentException $e) {
            return $this->rpcError($id, -32602, $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return $this->rpcError($id, -32603, 'Erreur interne du serveur MCP.');
        }
    }

    public function info(Request $request): JsonResponse
    {
        if (str_contains(strtolower((string) $request->header('Accept', '')), 'text/event-stream')) {
            return response()->json(
                ['error' => 'SSE non pris en charge. Utilisez POST /mcp.'],
                405,
                ['Allow' => 'POST'] + $this->rpcHeaders()
            );
        }

        return response()->json([
            'name' => SiteProfile::MCP_NAME,
            'title' => SiteProfile::NAME,
            'description' => "Serveur MCP en lecture seule pour découvrir les formations et les coordonnées des Éditions Qui Soli Deo.",
            'endpoint' => SiteProfile::url('/mcp'),
            'transport' => 'streamable-http',
            'protocolVersions' => self::PROTOCOL_VERSIONS,
            'serverCard' => SiteProfile::url('/mcp/server-card'),
            'documentation' => SiteProfile::url('/llms.txt'),
        ], 200, $this->rpcHeaders(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
    }

    public function preflight(): Response
    {
        return response()->noContent(204, [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, MCP-Protocol-Version, Mcp-Session-Id',
            'Access-Control-Max-Age' => '86400',
        ]);
    }

    public function serverCardLegacy(): Response
    {
        // Carte hybride : elle garde les champs requis par le schéma actuel
        // (name, description, version, remotes) et ajoute les champs de la
        // proposition SEP-1649 encore lus par certains clients.
        $card = $this->serverCardData();
        $card['version'] = SiteProfile::MCP_VERSION;
        $card['protocolVersion'] = self::LATEST_PROTOCOL;
        $card['serverInfo'] = [
            'name' => SiteProfile::MCP_NAME,
            'title' => SiteProfile::NAME,
            'version' => SiteProfile::MCP_VERSION,
        ];
        $card['iconUrl'] = SiteProfile::url('/assets/quisolideo-logo.png');
        $card['documentationUrl'] = SiteProfile::url('/llms.txt');
        $card['transport'] = [
            'type' => 'streamable-http',
            'endpoint' => SiteProfile::url('/mcp'),
        ];
        $card['capabilities'] = [
            'tools' => ['listChanged' => false],
        ];
        $card['tools'] = $this->tools();

        return $this->jsonResponse($card, 'application/json');
    }

    public function serverCardV1(): Response
    {
        return $this->jsonResponse($this->serverCardData(), 'application/json');
    }

    public function serverCard(): Response
    {
        return $this->jsonResponse($this->serverCardData(), 'application/mcp-server-card+json');
    }

    private function serverCardData(): array
    {
        return [
            '$schema' => 'https://static.modelcontextprotocol.io/schemas/v1/server-card.schema.json',
            'name' => SiteProfile::MCP_NAME,
            'title' => SiteProfile::NAME,
            'description' => self::CARD_DESCRIPTION,
            'version' => SiteProfile::MCP_VERSION,
            'websiteUrl' => SiteProfile::url('/'),
            'icons' => [
                [
                    'src' => SiteProfile::url('/assets/quisolideo-logo.png'),
                    'mimeType' => 'image/png',
                    'sizes' => ['256x256'],
                ],
            ],
            'remotes' => [
                [
                    'type' => 'streamable-http',
                    'url' => SiteProfile::url('/mcp'),
                    'supportedProtocolVersions' => self::PROTOCOL_VERSIONS,
                ],
            ],
        ];
    }

    public function aiCatalog(): Response
    {
        $catalog = [
            'specVersion' => '1.0',
            'entries' => [
                [
                    'identifier' => 'urn:air:quisolideo.com:mcp:site',
                    'type' => 'application/mcp-server-card+json',
                    'url' => SiteProfile::url('/mcp/server-card'),
                ],
            ],
        ];

        return $this->jsonResponse($catalog, 'application/ai-catalog+json');
    }

    private function initialize(array $params): array
    {
        $requested = $params['protocolVersion'] ?? null;

        $version = is_string($requested) && in_array($requested, self::PROTOCOL_VERSIONS, true)
            ? $requested
            : self::LATEST_PROTOCOL;

        return [
            'protocolVersion' => $version,
            'capabilities' => [
                'tools' => ['listChanged' => false],
            ],
            'serverInfo' => [
                'name' => SiteProfile::MCP_NAME,
                'title' => SiteProfile::NAME,
                'version' => SiteProfile::MCP_VERSION,
                'websiteUrl' => SiteProfile::url('/'),
            ],
            'instructions' => "Serveur MCP en lecture seule des Éditions Qui Soli Deo. Utilisez list_formations ou search_formations pour découvrir les parcours, get_formation pour une fiche, et get_site_information pour les coordonnées et les pages principales.",
        ];
    }

    private function tools(): array
    {
        return [
            [
                'name' => 'get_site_information',
                'title' => 'Informations sur le site',
                'description' => "Retourne l'identité, les coordonnées et les pages principales des Éditions Qui Soli Deo.",
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'list_formations',
                'title' => 'Lister les formations',
                'description' => 'Liste les formations et programmes publiés par les Éditions Qui Soli Deo.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'limit' => [
                            'type' => 'integer',
                            'minimum' => 1,
                            'maximum' => 50,
                            'description' => 'Nombre maximum de résultats (50 par défaut).',
                        ],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'search_formations',
                'title' => 'Rechercher une formation',
                'description' => 'Recherche des formations par mot-clé dans le titre, la description ou le contenu.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'query' => [
                            'type' => 'string',
                            'minLength' => 2,
                            'description' => 'Mot-clé à rechercher.',
                        ],
                        'limit' => [
                            'type' => 'integer',
                            'minimum' => 1,
                            'maximum' => 50,
                            'description' => 'Nombre maximum de résultats (50 par défaut).',
                        ],
                    ],
                    'required' => ['query'],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
            [
                'name' => 'get_formation',
                'title' => 'Détail d’une formation',
                'description' => "Retourne la fiche d'une formation à partir de son slug.",
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'slug' => [
                            'type' => 'string',
                            'description' => 'Identifiant de la formation (slug).',
                        ],
                    ],
                    'required' => ['slug'],
                    'additionalProperties' => false,
                ],
                'annotations' => [
                    'readOnlyHint' => true,
                    'destructiveHint' => false,
                    'idempotentHint' => true,
                    'openWorldHint' => false,
                ],
            ],
        ];
    }

    private function callTool(array $params): array
    {
        $name = $params['name'] ?? null;
        $arguments = $params['arguments'] ?? [];

        if (! is_string($name) || $name === '') {
            throw new \InvalidArgumentException("Le nom de l'outil est requis.");
        }

        if ($arguments === null) {
            $arguments = [];
        }

        if (! is_array($arguments)) {
            throw new \InvalidArgumentException('Les arguments doivent être un objet JSON.');
        }

        return match ($name) {
            'get_site_information' => $this->textResult(PublicContent::siteInformation()),
            'list_formations' => $this->textResult($this->listFormations($arguments)),
            'search_formations' => $this->textResult($this->searchFormations($arguments)),
            'get_formation' => $this->getFormation($arguments),
            default => $this->toolError('Outil inconnu : '.$name),
        };
    }

    private function listFormations(array $arguments): array
    {
        $limit = $this->limit($arguments['limit'] ?? 50);
        $trainings = PublicContent::trainings($limit);

        return [
            'count' => $trainings->count(),
            'formations' => $trainings
                ->map(fn (Training $training) => PublicContent::trainingData($training))
                ->values()
                ->all(),
        ];
    }

    private function searchFormations(array $arguments): array
    {
        $query = $arguments['query'] ?? null;

        if (! is_string($query) || mb_strlen(trim($query)) < 2) {
            throw new \InvalidArgumentException('Le paramètre query doit contenir au moins 2 caractères.');
        }

        $query = trim($query);
        $limit = $this->limit($arguments['limit'] ?? 50);
        $term = '%'.$query.'%';

        $trainings = Training::query()
            ->where(function ($builder) use ($term) {
                $builder->where('title', 'like', $term)
                    ->orWhere('short_description', 'like', $term)
                    ->orWhere('content', 'like', $term);
            })
            ->latest()
            ->take($limit)
            ->get();

        return [
            'query' => $query,
            'count' => $trainings->count(),
            'formations' => $trainings
                ->map(fn (Training $training) => PublicContent::trainingData($training))
                ->values()
                ->all(),
        ];
    }

    private function getFormation(array $arguments): array
    {
        $slug = $arguments['slug'] ?? null;

        if (! is_string($slug) || trim($slug) === '') {
            throw new \InvalidArgumentException('Le paramètre slug est requis.');
        }

        $training = Training::query()->where('slug', trim($slug))->first();

        if (! $training) {
            return $this->toolError('Aucune formation trouvée pour ce slug.');
        }

        return $this->textResult([
            'formation' => PublicContent::trainingData($training),
        ]);
    }

    private function limit(mixed $value): int
    {
        $limit = is_numeric($value) ? (int) $value : 50;

        return max(1, min(50, $limit));
    }

    private function textResult(array $data): array
    {
        return [
            'content' => [
                [
                    'type' => 'text',
                    'text' => json_encode(
                        $data,
                        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE
                    ),
                ],
            ],
            'isError' => false,
        ];
    }

    private function toolError(string $message): array
    {
        return [
            'content' => [
                ['type' => 'text', 'text' => $message],
            ],
            'isError' => true,
        ];
    }

    private function rpcResult(mixed $id, array|object $result): JsonResponse
    {
        return response()->json(
            ['jsonrpc' => '2.0', 'id' => $id, 'result' => $result],
            200,
            $this->rpcHeaders(),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    private function rpcError(mixed $id, int $code, string $message, int $status = 200): JsonResponse
    {
        return response()->json(
            [
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => ['code' => $code, 'message' => $message],
            ],
            $status,
            $this->rpcHeaders(),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE
        );
    }

    private function rpcHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'POST, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, MCP-Protocol-Version, Mcp-Session-Id',
            'Cache-Control' => 'no-store',
            'MCP-Protocol-Version' => self::LATEST_PROTOCOL,
        ];
    }

    private function jsonResponse(array $data, string $contentType): Response
    {
        $json = json_encode(
            $data,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT | JSON_INVALID_UTF8_SUBSTITUTE
        ) ?: '{}';

        $etag = '"'.md5($json).'"';

        $headers = [
            'Content-Type' => $contentType,
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, OPTIONS',
            'Access-Control-Allow-Headers' => 'Content-Type, Accept, If-None-Match',
            'Access-Control-Expose-Headers' => 'ETag',
            'Cache-Control' => 'public, max-age=3600',
            'ETag' => $etag,
        ];

        if (trim((string) request()->header('If-None-Match')) === $etag) {
            return response()->noContent(304, $headers);
        }

        return response($json, 200, $headers);
    }
}
