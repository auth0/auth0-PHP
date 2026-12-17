<?php

declare(strict_types=1);

use Auth0\SDK\Event\HttpRequestBuilt;
use GuzzleHttp\Psr7\Request;

uses()->group('event', 'event.http_request_built');

it('handles RequestInterface properly', function(): void {
    $request1 = new Request('GET', 'https://example.com/');
    $request2 = $request1->withMethod('POST');

    $event = new HttpRequestBuilt($request1);
    expect($event->get())->toEqual($request1);

    $event->set($request2);
    expect($event->get())->toEqual($request2);
});
