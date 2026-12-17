<?php

declare(strict_types=1);

use Auth0\SDK\Event\HttpResponseReceived;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;

uses()->group('event', 'event.http_response_received');

it('handles RequestInterface properly', function(): void {
    $request1 = new Request('GET', 'https://example.com/');
    $request2 = $request1->withMethod('POST');

    $response1 = new Response(200);
    $response2 = $response1->withStatus(201);

    $event = new HttpResponseReceived($response1, $request1);
    expect($event->get())->toEqual($response1);

    expect($event->getRequest())->toEqual($request1);
    $this->assertNotEquals($request2, $event->getRequest());

    $event->set($response2);
    expect($event->get())->toEqual($response2);
    $this->assertNotEquals($response1, $event->get());
});
