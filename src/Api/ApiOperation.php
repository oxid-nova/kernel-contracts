<?php

declare(strict_types=1);

namespace OxidNova\KernelContracts\Api;

/**
 * One operation of the public API that a domain module implements (architecture document, sections 6.1
 * and 6.2). The kernel does the routing, the authentication, the scope check and the error format. It then
 * calls this adapter, which maps the request of that API version onto the module interface of the module
 * and the result back onto the response of the contract.
 *
 * An adapter has no state of a request: it is one service for all requests of a worker.
 *
 * @api The callers are in other packages: the kernel calls the method, a domain module implements it.
 */
interface ApiOperation
{
    public function handle(ApiRequest $request): ApiResult;
}
