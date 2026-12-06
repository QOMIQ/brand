<?php

use Qomiq\Brand\Logo;

/*
| Loga z CorelDRAW měla deklaraci UTF-16, natvrdo barvu a viewBox 100×100.
| Vyčištěná verze: UTF-8, currentColor, ořezaný viewBox, popisek pro čtečky.
*/

it('loga jsou ciste SVG s barvou z textu', function (string $file) {
    $svg = (string) file_get_contents(Logo::path($file));

    expect($svg)->toStartWith('<svg ')
        ->not->toContain('<?xml')
        ->not->toContain('CorelDRAW')
        ->not->toContain('#2B2A29')
        ->not->toContain('viewBox="0 0 100 100"')
        ->toContain('="currentColor"')
        ->toContain('aria-label="QOMIQ"')
        ->not->toContain('17.386')
        ->not->toContain('1.447 39.033')
        ->and(mb_check_encoding($svg, 'UTF-8'))->toBeTrue();
})->with(['qomiq-symbol.svg', 'qomiq-wordmark.svg']);

it('favicon je data URI se svetlou variantou pro tmavy rezim', function () {
    $uri = Logo::faviconDataUri();

    expect($uri)->toStartWith('data:image/svg+xml;base64,');

    $svg = base64_decode(substr($uri, strlen('data:image/svg+xml;base64,')));

    expect($svg)->toContain('<svg ')
        ->toContain('#121212')
        ->toContain('prefers-color-scheme:dark')
        ->toContain('viewBox="120 120 760 760"');
});

it('masky symbolu maji id s prefixem, credit vlastni', function () {
    expect((string) Logo::symbol(idPrefix: 'test-a'))->toContain('id="test-a-mask-a"')->toContain('url(#test-a-mask-b)')
        ->not->toMatch('/id="[ab]"/')->not->toContain('qomiq-symbol-mask-')
        ->and((string) Logo::symbol())->toMatch('/id="qomiq-symbol(-\d+)?-mask-a"/')
        ->and((string) Logo::symbol(idPrefix: 'qomiq-credit'))->toMatch('/id="qomiq-credit(-\d+)?-mask-a"/');
});

it('kazde vlozeni symbolu na strance ma vlastni id masek', function () {
    // Filament kreslí logo v sidebaru i v horní liště.
    $first = (string) Logo::symbol(idPrefix: 'test-b');
    $second = (string) Logo::symbol(idPrefix: 'test-b');

    expect($first)->toContain('id="test-b-mask-a"')->toContain('url(#test-b-mask-a)')
        ->and($second)->toContain('id="test-b-2-mask-a"')->toContain('url(#test-b-2-mask-b)')
        ->not->toContain('"test-b-mask-');
});

it('vlozi tridu do inline SVG a escapuje ji', function () {
    expect((string) Logo::symbol('a" onload="x'))
        ->toStartWith('<svg class="a&quot; onload=&quot;x" ')
        ->and((string) Logo::wordmark())->toStartWith('<svg xmlns=');
});
