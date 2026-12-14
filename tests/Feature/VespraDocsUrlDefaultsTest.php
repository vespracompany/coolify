<?php

test('constants urls.docs defaults to the Vespra docs host', function () {
    expect(config('constants.urls.docs'))->toStartWith('https://www.vespra.cloud/docs')
        ->and(config('constants.urls.contact'))->toStartWith('https://www.vespra.cloud/docs');
});

test('API 404 payload uses configured docs URL', function () {
    $response = $this->getJson('/api/v1/definitely-not-a-real-vespra-route-'.uniqid());

    $response->assertNotFound()
        ->assertJsonPath('docs', config('constants.urls.docs'));
});
