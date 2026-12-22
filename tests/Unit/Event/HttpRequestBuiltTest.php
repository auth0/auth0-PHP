<?php

declare(strict_types=1);

use Auth0\SDK\Event\HttpRequestBuilt;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UriInterface;

uses()->group('event', 'event.http_request_built');

it('handles RequestInterface properly', function(): void {
    $request1 = new class() implements RequestInterface {
        public bool $test = false;
        public function getProtocolVersion(): string {}
        public function withProtocolVersion($version): static {}
        public function getHeaders(): array {}
        public function hasHeader($name): bool {}
        public function getHeader($name): array {}
        public function getHeaderLine($name): string {}
        public function withHeader($name, $value): static {}
        public function withAddedHeader($name, $value): static {}
        public function withoutHeader($name): static {}
        public function getBody(): StreamInterface {}
        public function withBody(StreamInterface $body): static {}
        public function getRequestTarget(): string {}
        public function withRequestTarget($requestTarget): static {}
        public function getMethod(): string {}
        public function withMethod($method): static {}
        public function getUri(): UriInterface {}
        public function withUri(UriInterface $uri, $preserveHost = false): static {}
    };

    $request2 = clone $request1;
    $request2->test = true;

    $event = new HttpRequestBuilt($request1);
    expect($event->get())->toEqual($request1);

    $event->set($request2);
    expect($event->get())->toEqual($request2);
});
