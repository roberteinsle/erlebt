<?php

it('bindet App-Icon und Manifest ein, und alle Dateien existieren', function () {
    $html = $this->get('/login')->assertOk()->getContent();

    foreach (['/favicon.ico', '/favicon.svg', '/apple-touch-icon.png', '/manifest.json'] as $path) {
        expect($html)->toContain('href="'.$path.'"')
            ->and(filesize(public_path($path)))->toBeGreaterThan(0);
    }

    $manifest = json_decode(file_get_contents(public_path('manifest.json')), true, flags: JSON_THROW_ON_ERROR);

    expect($manifest['display'])->toBe('standalone');
    foreach ($manifest['icons'] as $icon) {
        [$width, $height] = getimagesize(public_path($icon['src']));
        expect("{$width}x{$height}")->toBe($icon['sizes']);
    }
});
