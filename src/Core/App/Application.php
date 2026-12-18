<?php

namespace Framework\Core\App;

use Framework\Core\Exceptions\MethodNotAllowedException;
use Framework\Core\Exceptions\NotFoundException;
use Framework\Core\Request;
use Framework\Core\Response;
use Framework\Core\Routing\RouteBuilder;
use Framework\Core\Routing\Router;
use Framework\Repositories\SessionRepository;

readonly abstract class Application
{
    public Request $request;
    protected Router $router;

    public function __construct(protected SessionRepository $sessionRepository)
    {
        $this->request = Request::fromGlobals($this->sessionRepository);
        $this->router = new Router($this->registerRoutes()->build());
    }

    public abstract function registerRoutes(): RouteBuilder;

    public function createResponse(): Response
    {
        try {
            $response = $this->router->dispatch($this->request);
            $response->headers[] = "Content-Type: application/json; charset=UTF-8";
        } catch (MethodNotAllowedException|NotFoundException $e) {
            $response = new Response(get_class($e), $e instanceof NotFoundException ? 404 : 405);
            $response->body = [$e->getMessage()];
            $response->headers = ["Content-Type: application/json; charset=UTF-8"];
        }
        return $response;
    }
}