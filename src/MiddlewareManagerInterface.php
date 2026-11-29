<?php declare(strict_types=1);

namespace STDW\Contract\Http;


interface MiddlewareManagerInterface
{
    /**
     * @param MiddlewareInterface $middleware
     * @return void
     */
    public function add(MiddlewareInterface $middleware): void;

    /**
     * Defines the handler that ends the pipeline. It receives the request and
     * response and produces the final response (no $next): the pipeline's
     * terminal step.
     *
     * @param RequestHandlerInterface $handler
     * @return void
     */
    public function setFinalHandler(RequestHandlerInterface $handler): void;

    /**
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @return ResponseInterface
     */
    public function handle(RequestInterface $request, ResponseInterface $response): ResponseInterface;
}
