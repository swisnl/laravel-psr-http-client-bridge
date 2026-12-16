<?php

declare(strict_types=1);

namespace Swis\Laravel\Bridge\PsrHttpClient;

use GuzzleHttp\ClientInterface as GuzzleClientInterface;
use GuzzleHttp\Promise\PromiseInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Psr\Http\Client\ClientInterface as PsrClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Throwable;

class Client implements GuzzleClientInterface, PsrClientInterface
{
    /**
     * @var callable
     */
    protected $pendingRequestFactory;

    public function __construct(?callable $pendingRequestFactory = null)
    {
        $this->pendingRequestFactory = $pendingRequestFactory ?? static function (): PendingRequest {
            return Http::withOptions([]);
        };
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        return $this->newPendingRequest()
            ->withHeaders($request->getHeaders())
            ->send($request->getMethod(), (string) $request->getUri(), ['body' => $request->getBody()])
            ->toPsrResponse();
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        return $this->newPendingRequest()
            ->withHeaders($request->getHeaders())
            ->send($request->getMethod(), (string) $request->getUri(), array_merge(['body' => $request->getBody()], $options))
            ->toPsrResponse();
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function sendAsync(RequestInterface $request, array $options = []): PromiseInterface
    {
        /** @var PromiseInterface $promise */
        $promise = $this->newPendingRequest()
            ->async()
            ->withHeaders($request->getHeaders())
            ->send($request->getMethod(), (string) $request->getUri(), array_merge(['body' => $request->getBody()], $options));

        return $this->toPsrResponsePromise($promise);
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function request(string $method, $uri, array $options = []): ResponseInterface
    {
        return $this->newPendingRequest()
            ->send($method, (string) $uri, $options)
            ->toPsrResponse();
    }

    /**
     * @param  array<string, mixed>  $options
     */
    public function requestAsync(string $method, $uri, array $options = []): PromiseInterface
    {
        /** @var PromiseInterface $promise */
        $promise = $this->newPendingRequest()
            ->async()
            ->send($method, (string) $uri, $options);

        return $this->toPsrResponsePromise($promise);
    }

    /**
     * Get a client configuration option.
     *
     * This method is part of GuzzleHttp\ClientInterface in Guzzle 7, but was removed from it in Guzzle 8.
     *
     * @return mixed
     */
    public function getConfig(?string $option = null)
    {
        $options = $this->newPendingRequest()->getOptions();

        return $option === null ? $options : ($options[$option] ?? null);
    }

    protected function newPendingRequest(): PendingRequest
    {
        return call_user_func($this->pendingRequestFactory);
    }

    /**
     * Laravel fulfills its async promises with either a response or an exception (e.g. on connection failures),
     * whereas Guzzle promises must be fulfilled with a PSR-7 response and rejected with an exception.
     */
    protected function toPsrResponsePromise(PromiseInterface $promise): PromiseInterface
    {
        return $promise->then(static function (Response|Throwable $result): ResponseInterface {
            if ($result instanceof Throwable) {
                throw $result;
            }

            return $result->toPsrResponse();
        });
    }
}
