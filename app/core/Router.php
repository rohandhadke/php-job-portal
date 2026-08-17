<?php
/**
 * Router — URL to Controller Dispatch
 * 
 * Registers routes with HTTP method, URL pattern, handler, and optional middleware.
 * Supports URL parameters via {name} placeholders.
 *
 * Route handler format: 'module.ControllerName@action'
 *   e.g., 'jobs.JobController@index'
 *   maps to: app/modules/jobs/controllers/JobController.php → index()
 *
 * Usage (in routes.php):
 *   $router->get('/jobs', 'jobs.JobController@index');
 *   $router->get('/jobs/{id}', 'jobs.JobController@show');
 *   $router->post('/jobs', 'jobs.JobController@store', ['auth', 'role:employer']);
 */
class Router
{
    /** @var array Registered routes */
    private array $routes = [];

    /** @var array Named routes for URL generation */
    private array $namedRoutes = [];

    // ─── Route Registration ─────────────────────────────────

    /**
     * Register a GET route.
     */
    public function get(string $path, string $handler, array $middleware = [], ?string $name = null): void
    {
        $this->addRoute('GET', $path, $handler, $middleware, $name);
    }

    /**
     * Register a POST route.
     */
    public function post(string $path, string $handler, array $middleware = [], ?string $name = null): void
    {
        $this->addRoute('POST', $path, $handler, $middleware, $name);
    }

    /**
     * Register a route group with shared middleware.
     *
     * @param array    $middleware  Shared middleware for all routes in the group
     * @param callable $callback   Receives $router, registers routes inside
     */
    public function group(array $middleware, callable $callback): void
    {
        // Temporarily store group middleware
        $previousMiddleware = $this->groupMiddleware ?? [];
        $this->groupMiddleware = array_merge($previousMiddleware, $middleware);

        $callback($this);

        $this->groupMiddleware = $previousMiddleware;
    }

    /** @var array Current group middleware stack */
    private array $groupMiddleware = [];

    /**
     * Add a route to the registry.
     */
    private function addRoute(string $method, string $path, string $handler, array $middleware, ?string $name): void
    {
        // Merge group middleware with route-specific middleware
        $allMiddleware = array_merge($this->groupMiddleware, $middleware);

        $this->routes[] = [
            'method'     => $method,
            'path'       => $path,
            'handler'    => $handler,
            'middleware'  => $allMiddleware,
            'name'       => $name,
        ];

        if ($name) {
            $this->namedRoutes[$name] = $path;
        }
    }

    // ─── Dispatch ───────────────────────────────────────────

    /**
     * Match the current request to a route and dispatch it.
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = $this->parseUri();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $params = $this->matchRoute($route['path'], $uri);

            if ($params !== false) {
                // Run middleware stack
                Middleware::handle($route['middleware']);

                // Dispatch to controller
                $this->callHandler($route['handler'], $params);
                return;
            }
        }

        // No route matched — 404
        $this->handleNotFound();
    }

    /**
     * Parse the request URI, stripping query string.
     */
    private function parseUri(): string
    {
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $uri = rawurldecode($uri);
        return rtrim($uri, '/') ?: '/';
    }

    /**
     * Attempt to match a route pattern against a URI.
     *
     * @param string $routePath  e.g., '/jobs/{id}'
     * @param string $uri        e.g., '/jobs/42'
     * @return array|false       Named params on match, false otherwise
     */
    private function matchRoute(string $routePath, string $uri)
    {
        // Normalize route path
        $routePath = rtrim($routePath, '/') ?: '/';

        // Exact match (no parameters)
        if ($routePath === $uri) {
            return [];
        }

        // Extract parameter names from route pattern
        $paramNames = [];
        if (preg_match_all('/\{(\w+)\}/', $routePath, $matches)) {
            $paramNames = $matches[1];
        }

        if (empty($paramNames)) {
            return false; // No params and no exact match
        }

        // Convert route pattern to regex
        $pattern = preg_replace('/\{(\w+)\}/', '([^/]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches); // Remove full match

            $params = [];
            foreach ($paramNames as $i => $name) {
                $params[$name] = $matches[$i] ?? null;
            }

            return $params;
        }

        return false;
    }

    // ─── Controller Invocation ──────────────────────────────

    /**
     * Call the controller action.
     *
     * @param string $handler  e.g., 'jobs.JobController@index'
     * @param array  $params   URL parameters extracted from the route
     */
    private function callHandler(string $handler, array $params): void
    {
        // Parse handler: 'module.ControllerName@action'
        if (!str_contains($handler, '@')) {
            throw new Exception("Invalid handler format: {$handler} (expected 'module.Controller@action')");
        }

        [$controllerPath, $action] = explode('@', $handler, 2);

        if (!str_contains($controllerPath, '.')) {
            throw new Exception("Invalid controller path: {$controllerPath} (expected 'module.Controller')");
        }

        [$module, $controllerName] = explode('.', $controllerPath, 2);

        $controllerFile = BASE_PATH . "/app/modules/{$module}/controllers/{$controllerName}.php";

        if (!file_exists($controllerFile)) {
            throw new Exception("Controller not found: {$controllerFile}");
        }

        require_once $controllerFile;

        if (!class_exists($controllerName)) {
            throw new Exception("Class {$controllerName} not found in {$controllerFile}");
        }

        $controller = new $controllerName();

        if (!method_exists($controller, $action)) {
            throw new Exception("Action '{$action}' not found on controller {$controllerName}");
        }

        // Call the action with URL parameters as arguments
        call_user_func_array([$controller, $action], $params);
    }

    // ─── Error Handling ─────────────────────────────────────

    /**
     * Handle 404 Not Found.
     */
    private function handleNotFound(): void
    {
        http_response_code(404);

        if (isAjax()) {
            jsonResponse(['error' => 'Not found.'], 404);
        }

        // Try to load a 404 view
        $errorView = BASE_PATH . '/app/shared/errors/404.php';
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo '<h1>404 — Page Not Found</h1>';
            echo '<p>The page you are looking for does not exist.</p>';
            echo '<p><a href="/">Go Home</a></p>';
        }
        exit;
    }

    // ─── URL Generation ─────────────────────────────────────

    /**
     * Generate a URL for a named route.
     *
     * @param string $name    Route name
     * @param array  $params  Route parameters to substitute
     * @return string
     */
    public function urlFor(string $name, array $params = []): string
    {
        $path = $this->namedRoutes[$name] ?? null;
        if (!$path) {
            throw new Exception("Named route '{$name}' not found.");
        }

        foreach ($params as $key => $value) {
            $path = str_replace("{{$key}}", $value, $path);
        }

        return $path;
    }
}
