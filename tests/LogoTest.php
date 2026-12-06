<?php

use Qomiq\Brand\Logo;

/*
| Plugin bere nové logo z assets/logo/qq: značku QQ, slovní značku QOMIQ
| a limetkovou dlaždici jako favicon. Inline loga mají barvu z textu.
*/

it('symbol je znacka QQ s barvou z textu a popiskem', function () {
    $svg = (string) Logo::symbol();

    expect($svg)->toStartWith('<svg role="img" aria-label="QOMIQ" ')
        ->toContain('viewBox="120 120 760 760"')
        ->toContain('<circle cx="602.5" cy="395.2" r="204.5"/>')
        ->toContain('stroke="currentColor"')
        ->not->toContain('17.386');
});

it('slovni znacka je nova QOMIQ s barvou z textu', function () {
    expect((string) Logo::wordmark())->toStartWith('<svg ')
        ->toContain('viewBox="-4 -4 2312 506"')
        ->toContain('stroke="currentColor"')
        ->toContain('aria-label="QOMIQ"')
        ->not->toContain('1.447 39.033');
});

it('masky symbolu maji na strance unikatni id', function () {
    $first = (string) Logo::symbol();
    $second = (string) Logo::symbol();

    preg_match_all('/id="([^"]+)"/', $first.$second, $ids);

    expect($ids[1])->toHaveCount(4)
        ->and(array_unique($ids[1]))->toHaveCount(4)
        ->and($first)->not->toMatch('/id="[ab]"|url\(#[ab]\)/');

    foreach ($ids[1] as $id) {
        expect($first.$second)->toContain("url(#{$id})");
    }
});

it('favicon je limetkova dlazdice QQ', function () {
    $uri = Logo::faviconDataUri();

    expect($uri)->toStartWith('data:image/svg+xml;base64,');

    $svg = base64_decode(substr($uri, strlen('data:image/svg+xml;base64,')));

    expect($svg)->toBe(trim((string) file_get_contents(Logo::path('qq/qq-dlazdice.svg'))))
        ->toContain('viewBox="0 0 64 64"')
        ->toContain('fill="#c8ff3d"');
});

it('vlozi tridu do inline SVG a escapuje ji', function () {
    expect((string) Logo::symbol('a" onload="x'))
        ->toStartWith('<svg class="a&quot; onload=&quot;x" ')
        ->and((string) Logo::wordmark('b'))->toStartWith('<svg class="b" xmlns=');
});

it('stare soubory loga zustavaji kvuli projektum, co je ctou primo', function (string $file) {
    // Např. faktury v QOMIQ/eshop: Logo::path('qomiq-symbol.svg').
    expect(Logo::path($file))->toBeFile();
})->with(['qomiq-symbol.svg', 'qomiq-wordmark.svg', 'favicon.svg']);
