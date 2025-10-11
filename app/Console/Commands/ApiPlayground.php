<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Infrastructure\Persistence\Eloquent\Models\UserModel;
use Illuminate\Console\Command;
use Illuminate\Routing\Route;
use Illuminate\Routing\RouteCollectionInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

use function array_key_exists;
use function array_slice;
use function count;
use function function_exists;
use function in_array;
use function is_array;
use function is_string;
use function Laravel\Prompts\confirm;
use function Laravel\Prompts\error;
use function Laravel\Prompts\info;
use function Laravel\Prompts\intro;
use function Laravel\Prompts\note;
use function Laravel\Prompts\outro;
use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\spin;
use function Laravel\Prompts\table;
use function Laravel\Prompts\text;
use function Laravel\Prompts\textarea;
use function Laravel\Prompts\warning;

final class ApiPlayground extends Command
{
    protected $signature = 'api:playground
        {--base-url= : Base URL του API}
        {--token= : Προαιρετικό Bearer token}';

    protected $description = 'Interactive API playground για όλα τα api/* endpoints (Laravel Prompts).';

    /** @var array{base_url:string|null, token:string, user:array{id:string,name:string,email:string}|null} */
    private array $state = [
        'base_url' => null,
        'token' => '',
        'user' => null,
    ];

    private string $sessionPath = 'api_playground_session.json';

    private string $historyPath = 'api_playground_history.json';

    public function handle(): int
    {
        intro('API Playground');

        $this->loadSession();

        // CLI options override session
        $optBase = $this->option('base-url');

        if (is_string($optBase) && $optBase !== '') {
            $this->state['base_url'] = $optBase;
        }

        $optTok = $this->option('token');

        if (is_string($optTok) && $optTok !== '') {
            $this->state['token'] = $optTok;
        }

        $this->promptConnection();
        $this->loginAsUserFlow();

        while (true) {
            $endpoints = $this->discoverEndpoints();

            if ($endpoints->isEmpty()) {
                warning('Δεν βρέθηκαν api/* routes.');

                if (! confirm('Ξαναπροσπάθεια;')) {
                    break;
                }

                continue;
            }

            $key = $this->pickEndpoint($endpoints);

            if ($key === null) {
                if (! confirm('Έξοδος;')) {
                    continue;
                }
                break;
            }

            /** @var array{uri:string,methods:list<string>}|null $ep */
            $ep = $endpoints->get($key);

            if ($ep === null) {
                warning('Άκυρο endpoint.');

                continue;
            }

            /** @var list<string> $methodOptions */
            $methodOptions = $ep['methods'];
            $methodSel = count($methodOptions) === 1
                ? $methodOptions[0]
                : select('Μέθοδος', $methodOptions);
            $method = is_string($methodSel) ? $methodSel : (string) $methodSel;

            $base = rtrim((string) ($this->state['base_url'] ?? ''), '/');
            $uri = $ep['uri'];

            // Path params
            $pathParams = $this->extractPathParams($uri);
            /** @var array<string,string> $paramsValues */
            $paramsValues = [];

            foreach ($pathParams as $p) {
                $paramsValues[$p] = text('Path param {' . $p . '}');
            }
            $resolvedUri = $this->injectPathParams($uri, $paramsValues);
            $fullUrl = $base . '/' . ltrim($resolvedUri, '/');

            // Query params
            /** @var array<string,string> $query */
            $query = [];

            if (confirm('Query params;')) {
                $qStr = text('Query string π.χ. page=1&per_page=10');

                if (trim($qStr) !== '') {
                    $query = $this->parseQueryString($qStr);
                }
            }

            // Headers
            /** @var array<string,string> $headers */
            $headers = ['Accept' => 'application/json'];
            $tok = (string) ($this->state['token'] ?? '');

            if ($tok !== '') {
                $headers['Authorization'] = 'Bearer ' . $tok;
            }

            if (confirm('Πρόσθετα headers;')) {
                while (true) {
                    $line = text('Header ως Key: Value (κενό για τέλος)');

                    if (trim($line) === '') {
                        break;
                    }

                    if (! str_contains($line, ':')) {
                        warning('Δώσε "Key: Value".');

                        continue;
                    }
                    [$k, $v] = array_map('trim', explode(':', $line, 2));

                    if ($k !== '') {
                        $headers[$k] = $v;
                    }
                }
            }

            // Body
            $hasBody = in_array($method, ['POST', 'PUT', 'PATCH'], true);
            /** @var array<string,mixed>|null $body */
            $body = null;

            if ($hasBody && confirm('JSON body;')) {
                $jsonRaw = textarea('JSON body');
                $jsonRaw = $jsonRaw ?: '';
                $body = $this->decodeJsonOrNull($jsonRaw);

                if ($body === null && trim($jsonRaw) !== '') {
                    warning('Μη έγκυρο JSON. Θα σταλεί κενό σώμα.');
                }
                $headers['Content-Type'] = 'application/json';
            }

            // Εκτέλεση
            $response = spin(
                function() use ($method, $fullUrl, $headers, $query, $body) {
                    $req = Http::timeout(30)->withHeaders($headers);

                    if (in_array($method, ['GET', 'DELETE'], true)) {
                        return $method === 'GET'
                            ? $req->get($fullUrl, $query)
                            : $req->delete($fullUrl, $query);
                    }

                    return $req->send((string) $method, $fullUrl, [
                        'query' => $query,
                    ] + ($body !== null ? ['json' => $body] : []));
                },
                $method . ' ' . $fullUrl,
            );

            // Απόκριση
            $status = $response->status();
            info('HTTP ' . $status);

            /** @var array<string,list<string>> $hdrMap */
            $hdrMap = $response->headers();

            /** @var list<array{0:string,1:string}> $rows */
            $rows = [];

            foreach ($hdrMap as $k => $vals) {
                $rows[] = [$k, implode(', ', $vals)];
            }

            if ($rows !== []) {
                table(['Header', 'Value'], $rows);
            }

            $bodyText = $this->prettyBody((string) $response->body(), $response->header('Content-Type'));
            note($bodyText === '' ? '[empty body]' : $bodyText);

            // cURL
            note($this->buildCurl($method, $fullUrl, $headers, $query, $body));

            // Ιστορικό
            $email = $this->state['user']['email'] ?? null;
            $this->saveHistory([
                'ts' => now()->toIso8601String(),
                'user' => is_string($email) ? $email : null,
                'method' => $method,
                'url' => $fullUrl,
                'query' => $query,
                'status' => $status,
            ]);

            if (! confirm('Νέα κλήση;')) {
                break;
            }
        }

        outro('Τέλος.');

        return self::SUCCESS;
    }

    private function promptConnection(): void
    {
        $baseDefault = $this->state['base_url'] ?? null;

        if (! is_string($baseDefault)) {
            $baseDefault = (string) ($baseDefault ?? '');
        }

        $configUrl = config('app.url');
        $baseDefault = $baseDefault !== ''
            ? $baseDefault
            : (is_string($configUrl) ? $configUrl : 'http://localhost');

        $in = text('Base URL [' . $baseDefault . ']');
        $this->state['base_url'] = $in !== '' ? $in : $baseDefault;

        if (($this->state['token'] ?? '') !== '') {
            if (! confirm('Διατήρηση υπάρχοντος Bearer token;')) {
                $this->state['token'] = '';
            }
        }
        $this->saveSession();
    }

    private function loginAsUserFlow(): void
    {
        // Αν έχουμε token και δεν θέλουμε re-login
        if (($this->state['token'] ?? '') !== '') {
            if (! confirm('Επανείσοδος ως χρήστης;')) {
                $this->announceUser();

                return;
            }
        }

        /** @var \Illuminate\Database\Eloquent\Collection<int,UserModel> $users */
        $users = UserModel::query()->orderBy('name')->limit(50)->get(['id', 'name', 'email']);

        if ($users->isEmpty()) {
            warning('Δεν υπάρχουν χρήστες στη βάση.');

            return;
        }

        /** @var array<string,non-empty-string> $options */
        $options = [];

        foreach ($users as $u) {
            $label = ($u->name ?: '(no-name)') . ' <' . $u->email . '>';
            $options[(string) $u->id] = $label;
        }

        $pickedId = select('Επίλεξε χρήστη για login', $options);
        $pickedId = is_string($pickedId) ? $pickedId : (string) $pickedId;

        /** @var UserModel|null $user */
        $user = $users->firstWhere('id', $pickedId);

        if (! $pickedId || ! $user) {
            warning('Δεν επιλέχθηκε χρήστης.');

            return;
        }

        // Default password
        $pwd = 'password';

        if (! confirm('Χρήση default κωδικού "password";')) {
            $in = password('Κωδικός');

            if ($in !== '') {
                $pwd = $in;
            }
        }

        $base = rtrim((string) ($this->state['base_url'] ?? ''), '/');
        $loginUrl = $base . '/api/auth/login';

        $resp = spin(
            function() use ($loginUrl, $user, $pwd) {
                return Http::timeout(30)
                    ->acceptJson()
                    ->post($loginUrl, [
                        'email' => (string) $user->email,
                        'password' => $pwd,
                    ]);
            },
            'Login ' . $user->email,
        );

        if (! $resp->successful()) {
            error('Αποτυχία login. HTTP ' . $resp->status());

            return;
        }

        $json = $resp->json();
        $token = is_array($json) ? ($json['token'] ?? null) : null;

        if (! is_string($token) || $token === '') {
            error('Δεν βρέθηκε token στην απόκριση.');

            return;
        }

        $this->state['token'] = $token;
        $this->state['user'] = [
            'id' => (string) $user->id,
            'name' => (string) $user->name,
            'email' => (string) $user->email,
        ];
        $this->saveSession();
        $this->announceUser();
    }

    private function announceUser(): void
    {
        $u = $this->state['user'];

        if (is_array($u) && ($this->state['token'] ?? '') !== '') {
            $name = $u['name'] ?? null;
            $email = $u['email'] ?? null;
            info('Συνδέθηκες ως ' . (is_string($name) ? $name : '(unknown)') . ' <' . (is_string($email) ? $email : 'unknown') . '>');
        } elseif (($this->state['token'] ?? '') !== '') {
            info('Token σε χρήση.');
        }
    }

    /**
     * @return Collection<string, array{uri:string,methods:list<string>}>
     */
    private function discoverEndpoints(): Collection
    {
        /** @var Collection<string, array{uri:string,methods:list<string>}> $out */
        $out = collect();

        /** @var RouteCollectionInterface $routes */
        $routes = app('router')->getRoutes();
        /** @var list<Route> $list */
        $list = method_exists($routes, 'getRoutes') ? $routes->getRoutes() : [];

        foreach ($list as $route) {
            $uri = $route->uri();

            if (! Str::startsWith($uri, 'api/')) {
                continue;
            }

            /** @var list<string> $methods */
            $methods = array_values(array_diff($route->methods(), ['HEAD', 'OPTIONS']));

            if ($methods === []) {
                continue;
            }

            $key = implode('|', $methods) . ' ' . $uri;
            $out->put($key, ['uri' => $uri, 'methods' => $methods]);
        }

        /** @var Collection<string, array{uri:string,methods:list<string>}> $sorted */
        $sorted = $out->sortKeys();

        return $sorted;
    }

    /**
     * @param Collection<string, array{uri:string,methods:list<string>}> $endpoints
     */
    private function pickEndpoint(Collection $endpoints): ?string
    {
        /** @var list<string> $keys */
        $keys = $endpoints->keys()->values()->all();

        if (function_exists('Laravel\\Prompts\\search')) {
            /**
             * @param string $term
             *
             * @return list<string>
             */
            $provider = function(string $term) use ($keys): array {
                if ($term === '') {
                    return array_slice($keys, 0, 20);
                }
                $term = Str::lower($term);
                $filtered = array_values(array_filter($keys, static function(string $k) use ($term): bool {
                    return Str::contains(Str::lower($k), $term);
                }));

                return array_slice($filtered, 0, 20);
            };

            $picked = \Laravel\Prompts\search('Διάλεξε endpoint (search)', $provider, 'π.χ. posts, comments, users', 10);

            return is_string($picked) ? $picked : null;
        }

        $picked = select('Διάλεξε endpoint', $keys);

        return is_string($picked) ? $picked : null;
    }

    /** @return list<string> */
    private function extractPathParams(string $uri): array
    {
        /** @var array{0:list<string>,1:list<string>} $m */
        $m = [[], []];
        preg_match_all('/\{([^\}]+)\}/', $uri, $m);

        return $m[1];
    }

    /** @param array<string,string> $vals */
    private function injectPathParams(string $uri, array $vals): string
    {
        foreach ($vals as $k => $v) {
            $uri = str_replace('{' . $k . '}', $v, $uri);
        }

        return $uri;
    }

    /** @return array<string,string> */
    private function parseQueryString(string $qs): array
    {
        $out = [];

        foreach (explode('&', $qs) as $pair) {
            $pair = trim($pair);

            if ($pair === '') {
                continue;
            }
            [$k, $v] = array_pad(explode('=', $pair, 2), 2, '');
            $out[urldecode($k)] = urldecode($v);
        }

        return $out;
    }

    /** @return array<string,mixed>|null */
    private function decodeJsonOrNull(?string $raw): ?array
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }
        try {
            $d = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

            if (! is_array($d)) {
                return null;
            }
            /** @var array<string,mixed> $out */
            $out = [];

            foreach ($d as $k => $v) {
                if (is_string($k)) {
                    $out[$k] = $v;
                }
            }

            return $out;
        } catch (Throwable) {
            return null;
        }
    }

    private function prettyBody(string $raw, ?string $contentType): string
    {
        $ct = $contentType ? Str::lower($contentType) : '';

        if (Str::contains($ct, 'application/json')) {
            $dec = json_decode($raw, true);

            if (json_last_error() === JSON_ERROR_NONE) {
                $pretty = json_encode($dec, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);

                return is_string($pretty) ? $pretty : '';
            }
        }

        return trim($raw);
    }

    /**
     * @param array<string,string>     $headers
     * @param array<string,string>     $query
     * @param array<string,mixed>|null $body
     */
    private function buildCurl(string $method, string $url, array $headers, array $query, ?array $body): string
    {
        $qs = $query ? ('?' . http_build_query($query)) : '';
        $parts = ['curl -i', '-X ' . $method];

        foreach ($headers as $k => $v) {
            $parts[] = '-H ' . escapeshellarg($k . ': ' . $v);
        }

        if ($body !== null) {
            $json = json_encode($body, JSON_UNESCAPED_SLASHES);
            $parts[] = '--data ' . escapeshellarg(is_string($json) ? $json : '{}');
        }
        $parts[] = escapeshellarg($url . $qs);

        return implode(' ', $parts);
    }

    private function loadSession(): void
    {
        try {
            if (Storage::disk('local')->exists($this->sessionPath)) {
                /** @var string $raw */
                $raw = Storage::disk('local')->get($this->sessionPath);
                $data = json_decode($raw, true);

                if (is_array($data)) {
                    foreach (['base_url', 'token', 'user'] as $k) {
                        if (! array_key_exists($k, $data)) {
                            continue;
                        }
                        $val = $data[$k];

                        switch ($k) {
                            case 'base_url':
                                $this->state[$k] = is_string($val) ? $val : null;
                                break;
                            case 'token':
                                $this->state[$k] = is_string($val) ? $val : '';
                                break;
                            case 'user':
                                if (is_array($val)) {
                                    $this->state[$k] = [
                                        'id' => isset($val['id']) && is_string($val['id']) ? $val['id'] : '',
                                        'name' => isset($val['name']) && is_string($val['name']) ? $val['name'] : '',
                                        'email' => isset($val['email']) && is_string($val['email']) ? $val['email'] : '',
                                    ];
                                }
                                break;
                        }
                    }
                }
            }
        } catch (Throwable) {
        }
    }

    private function saveSession(): void
    {
        try {
            $payload = json_encode([
                'base_url' => $this->state['base_url'],
                'token' => $this->state['token'],
                'user' => $this->state['user'],
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            Storage::disk('local')->put($this->sessionPath, is_string($payload) ? $payload : '{}');
        } catch (Throwable) {
        }
    }

    /** @param array<string,mixed> $entry */
    private function saveHistory(array $entry): void
    {
        try {
            /** @var list<array<string,mixed>> $hist */
            $hist = [];

            if (Storage::disk('local')->exists($this->historyPath)) {
                /** @var string $raw */
                $raw = Storage::disk('local')->get($this->historyPath);
                $dec = json_decode($raw, true);

                if (is_array($dec)) {
                    /** @var list<array<string,mixed>> $asList */
                    $asList = array_values(array_filter($dec, 'is_array'));
                    $hist = $asList;
                }
            }
            array_unshift($hist, $entry);
            $hist = array_slice($hist, 0, 50);
            $encoded = json_encode($hist, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            Storage::disk('local')->put($this->historyPath, is_string($encoded) ? $encoded : '[]');
        } catch (Throwable) {
        }
    }
}
