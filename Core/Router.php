<?php

namespace Core;

class Router
{
    private $routes = [];
    private $middleware = [];
    private $groupMiddleware = [];
    private $currentGroup = '';

    public function get($path, $handler, $middleware = [])
    {
        return $this->addRoute('GET', $path, $handler, $middleware);
    }

    public function post($path, $handler, $middleware = [])
    {
        return $this->addRoute('POST', $path, $handler, $middleware);
    }

    public function put($path, $handler, $middleware = [])
    {
        return $this->addRoute('PUT', $path, $handler, $middleware);
    }

    public function delete($path, $handler, $middleware = [])
    {
        return $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    public function patch($path, $handler, $middleware = [])
    {
        return $this->addRoute('PATCH', $path, $handler, $middleware);
    }

    public function group($prefix, $callback, $middleware = [])
    {
        $previousGroup = $this->currentGroup;
        $previousMiddleware = $this->groupMiddleware;
        
        $this->currentGroup = $prefix;
        $this->groupMiddleware = array_merge($this->groupMiddleware, $middleware);
        
        $callback($this);
        
        $this->currentGroup = $previousGroup;
        $this->groupMiddleware = $previousMiddleware;
    }

    public function middleware($name, $callback)
    {
        $this->middleware[$name] = $callback;
    }

    private function addRoute($method, $path, $handler, $middleware = [])
    {
        $fullPath = $this->currentGroup . $path;
        $fullMiddleware = array_merge($this->groupMiddleware, $middleware);
        
        $this->routes[] = [
            'method' => $method,
            'path' => $fullPath,
            'handler' => $handler,
            'middleware' => $fullMiddleware
        ];
        
        return $this;
    }

    public function debugRoutes()
    {
        echo "<h3>Registered Routes:</h3>";
        echo "<pre>";
        foreach ($this->routes as $route) {
            echo $route['method'] . " " . $route['path'] . " -> " . $route['handler'] . "\n";
        }
        echo "</pre>";
    }

    public function dispatch($method, $uri)
    {
        // Remove query string
        $uri = strtok($uri, '?');
        
        // Remove trailing slash (but keep root)
        if ($uri !== '/' && substr($uri, -1) === '/') {
            $uri = rtrim($uri, '/');
        }
        if (empty($uri)) {
            $uri = '/';
        }

        // Sort routes by specificity (non-parameterized routes first, then by length)
        // CRITICAL: This ensures exact matches are checked before pattern matches
        $sortedRoutes = $this->routes;
        usort($sortedRoutes, function($a, $b) {
            $aHasParams = strpos($a['path'], '{') !== false;
            $bHasParams = strpos($b['path'], '{') !== false;
            
            // Non-parameterized routes ALWAYS come first - this is critical
            if ($aHasParams !== $bHasParams) {
                return $aHasParams ? 1 : -1; // false comes before true
            }
            
            // If both have params or both don't, sort by length (longer/more specific first)
            $lengthDiff = strlen($b['path']) - strlen($a['path']);
            if ($lengthDiff !== 0) {
                return $lengthDiff;
            }
            
            // If same length and both parameterized, prioritize more specific routes
            // by checking which has more literal segments before first parameter
            if ($aHasParams && $bHasParams) {
                $aSegments = explode('/', $a['path']);
                $bSegments = explode('/', $b['path']);
                $aLiteralCount = 0;
                $bLiteralCount = 0;
                
                foreach ($aSegments as $seg) {
                    if (strpos($seg, '{') === false) {
                        $aLiteralCount++;
                    } else {
                        break;
                    }
                }
                
                foreach ($bSegments as $seg) {
                    if (strpos($seg, '{') === false) {
                        $bLiteralCount++;
                    } else {
                        break;
                    }
                }
                
                return $bLiteralCount - $aLiteralCount;
            }
            
            return 0;
        });

        // First pass: exact matches ONLY (non-parameterized routes)
        // This MUST happen before any pattern matching to prevent conflicts
        // We iterate through ALL routes first to check exact matches
        foreach ($sortedRoutes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            // Skip parameterized routes in first pass - they will be checked in second pass
            if (strpos($route['path'], '{') !== false) {
                continue;
            }
            
            // Exact match check for non-parameterized routes
            // This MUST match exactly, character by character
            if ($route['path'] === $uri) {
                // Execute middleware
                if (!$this->executeMiddleware($route['middleware'])) {
                    return false;
                }
                
                // Execute handler
                try {
                    return $this->executeHandler($route['handler'], []);
                } catch (\Exception $e) {
                    http_response_code(500);
                    echo "Handler execution error: " . $e->getMessage();
                    error_log("Router handler error: " . $e->getMessage() . "\n" . $e->getTraceAsString());
                    return false;
                }
            }
        }
        
        // Second pass: pattern matches (only for parameterized routes)
        foreach ($sortedRoutes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            // Skip non-parameterized routes (already checked in exact match pass)
            if (strpos($route['path'], '{') === false) {
                continue;
            }

            // Special case: prevent /products/{slug} from matching reserved words
            // This ensures /products/show matches exact route, not pattern
            if ($route['path'] === '/products/{slug}' && in_array($uri, ['/products/show', '/products/catalog', '/products/category'])) {
                continue; // Skip pattern match for reserved words
            }

            // Pattern match
            $pattern = $this->convertToRegex($route['path']);
            
            if (preg_match($pattern, $uri, $matches)) {
                // Remove the full match from matches array
                array_shift($matches);
                
                // Execute middleware
                if (!$this->executeMiddleware($route['middleware'])) {
                    return false;
                }
                
                // Execute handler
                return $this->executeHandler($route['handler'], $matches);
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "404 Not Found: " . htmlspecialchars($uri);
        return false;
    }

    private function convertToRegex($path)
    {
        // Convert route parameters to regex patterns
        // Exclude query strings from matching
        $pathWithoutQuery = strtok($path, '?');
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $pathWithoutQuery);
        $pattern = str_replace('/', '\/', $pattern);
        return '/^' . $pattern . '(\?.*)?$/';
    }

    private function executeMiddleware($middlewareList)
    {
        foreach ($middlewareList as $middleware) {
            if (isset($this->middleware[$middleware])) {
                $result = call_user_func($this->middleware[$middleware]);
                if ($result === false) {
                    return false;
                }
            }
        }
        return true;
    }

    private function executeHandler($handler, $params = [])
    {
        if (is_string($handler)) {
            // Controller@method format
            if (strpos($handler, '@') !== false) {
                list($controller, $method) = explode('@', $handler);
                $controllerClass = "\\App\\Controllers\\{$controller}";
                
                // Try to load the class file manually if autoloader fails
                if (!class_exists($controllerClass)) {
                    $controllerFile = BASE_PATH . '/app/Controllers/' . $controller . '.php';
                    if (file_exists($controllerFile)) {
                        require_once $controllerFile;
                    }
                }
                
                if (class_exists($controllerClass)) {
                    try {
                        $controllerInstance = new $controllerClass();
                        if (method_exists($controllerInstance, $method)) {
                            return call_user_func_array([$controllerInstance, $method], $params);
                        } else {
                            throw new \Exception("Method '{$method}' not found in {$controllerClass}");
                        }
                    } catch (\Exception $e) {
                        error_log("Router: Error instantiating {$controllerClass}: " . $e->getMessage());
                        throw new \Exception("Handler execution failed: " . $e->getMessage());
                    }
                } else {
                    throw new \Exception("Controller class '{$controllerClass}' not found");
                }
            }
        } elseif (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        throw new \Exception("Handler not found or not callable: " . (is_string($handler) ? $handler : gettype($handler)));
    }

    public function getRoutes()
    {
        return $this->routes;
    }

    public function url($path, $params = [])
    {
        $url = $path;
        
        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }
        
        return $url;
    }

    public function redirect($path, $statusCode = 302)
    {
        http_response_code($statusCode);
        header("Location: {$path}");
        exit;
    }

    public function back()
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? '/';
        $this->redirect($referer);
    }
}
