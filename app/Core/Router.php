<?php
namespace App\Core;

use App\Controllers\UrlController;

class Router
{
    private UrlController $controller;
    private string $method;
    private string $uri;

    public function __construct(string $baseUrl)
    {
        $this->controller = new UrlController($baseUrl);
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    //checking request and execute it
    public function dispatch(): void
    {
        if ($this->uri !== '/' && str_ends_with($this->uri, '/')) {
            $this->uri = rtrim($this->uri, '/');
        }

        // POST /api/v1/shorten
        if ($this->method === 'POST' && $this->uri === '/api/v1/shorten') {
            $this->controller->shorten();
            return;
        }

        // GET /api/v1/urls
        if ($this->method === 'GET' && $this->uri === '/api/v1/urls') {
            $this->controller->list();
            return;
        }

        // DELETE /api/v1/urls/{id}
        if ($this->method === 'DELETE' && preg_match('#^/api/v1/urls/(\d+)$#', $this->uri, $m)) {
            $this->controller->delete($m[1]);
            return;
        }

        // GET /{short_code}
        if ($this->method === 'GET' && preg_match('#^/([A-Za-z0-9]{4,12})$#', $this->uri, $m)) {
            $this->controller->redirect($m[1]);
            return;
        }

        Helpers::jsonResponse(['error' => 'not found'], 404);
    }
}
