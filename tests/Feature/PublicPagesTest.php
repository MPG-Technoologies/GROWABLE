<?php

test('about and services are public pages and discover still opens shop search', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Good places grow')
        ->assertSee('Discover local shops');

    $this->get(route('services'))
        ->assertOk()
        ->assertSee('Searchable shop directory')
        ->assertSee('Tracked review links');

    $home = $this->get(route('home'))->assertOk();
    preg_match('/<nav[^>]+aria-label="Public navigation"[^>]*>(.*?)<\/nav>/s', $home->getContent(), $navigation);

    expect($navigation[1] ?? '')->toContain('href="'.route('shops.index').'"');
});

test('public footer links to shop discovery and partner registration', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertSee('Explore all shops')
        ->assertSee('href="'.route('shops.index').'"', false)
        ->assertSee('Partner with Growable?')
        ->assertSee('href="'.route('register').'"', false)
        ->assertDontSee('Discover local. Support small.');
});
