<?php
class Router
{
    private array $routes = [];
    public function addRoute(
        string $method,
        string $path,
        callable $handler
    ): void {
        $pattern = preg_quote($path, '#');
        $pattern = str_replace(
            '\{id\}',
            '([1-9][0-9]*)',
            $pattern
        );
        $this->routes[] = [
            'method' => strtoupper($method),
            'pattern' => '#^' . $pattern . '$#',
            'handler' => $handler
        ];
    }
    public function handleRequest(
        string $method,
        string $path
    ): void {
        $method = strtoupper($method);
        $allowedMethods = [];
        foreach ($this->routes as $route) {
            if (preg_match($route['pattern'], $path, $matches)) {
                $allowedMethods[] = $route['method'];
                if ($route['method'] === $method) {
                    array_shift($matches);
                    $params = [];
                    foreach ($matches as $value) {
                        $id = filter_var(
                            $value,
                            FILTER_VALIDATE_INT
                        );
                        if ($id === false || $id <= 0) {
                            http_response_code(404);
                            echo '404 Not Found';
                            return;
                        }

                        $params[] = $id;
                    }
                    call_user_func_array(
                        $route['handler'],
                        $params
                    );
                    return;
                }
            }
        }
        if ($allowedMethods !== []) {
            http_response_code(405);
            header(
                'Allow: ' . implode(
                    ', ',
                    array_unique($allowedMethods)
                )
            );
            echo '405 Method Not Allowed';
            return;
        }
        http_response_code(404);
        echo '404 Not Found';
    }
}