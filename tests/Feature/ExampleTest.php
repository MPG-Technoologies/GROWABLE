<?php

test('returns a successful response', function () {
    $response = $this->get(route('home'));

    $response
        ->assertOk()
        ->assertSee('Discover businesses')
        ->assertSee('Top places')
        ->assertSee('Why Growable');
});
