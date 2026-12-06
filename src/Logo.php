<?php

namespace Qomiq\Brand;

use Illuminate\Support\HtmlString;

/**
 * Loga z assets/logo jako inline SVG (barva = currentColor, takže sedí na
 * světlém i tmavém pozadí) a favicon jako data URI (bez publikování souborů).
 */
final class Logo
{
    /** @var array<string, int> kolikrát byl prefix id masek použit (hlavička je v sidebaru i liště) */
    private static array $idPrefixes = [];

    /**
     * @param  bool  $decorative  vedle textu se značkou: skrýt čtečkám (aria-hidden), ať se název neopakuje
     * @param  string  $idPrefix  prefix id masek, ať se dvě značky na jedné stránce (hlavička, credit) nepletou
     */
    public static function symbol(string $class = '', bool $decorative = false, string $idPrefix = 'qomiq-symbol'): HtmlString
    {
        $svg = (string) self::inline('qomiq-symbol.svg', $class, $decorative);

        // Každé vložení na stránce má vlastní id masek: první prefix beze změny,
        // další s pořadím (-2, -3…). Shodná id by url(#…) svázala s první
        // značkou, a když je ta skrytá (sidebar na mobilu), zmizí řez i v druhé.
        $count = self::$idPrefixes[$idPrefix] = (self::$idPrefixes[$idPrefix] ?? 0) + 1;
        $prefix = $count === 1 ? $idPrefix : $idPrefix.'-'.$count;

        return new HtmlString(str_replace('qomiq-symbol-mask-', e($prefix).'-mask-', $svg));
    }

    public static function wordmark(string $class = ''): HtmlString
    {
        return self::inline('qomiq-wordmark.svg', $class);
    }

    public static function faviconDataUri(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode(self::file('favicon.svg'));
    }

    public static function path(string $file): string
    {
        return dirname(__DIR__).'/assets/logo/'.$file;
    }

    private static function inline(string $file, string $class, bool $decorative = false): HtmlString
    {
        $svg = self::file($file);

        if ($decorative) {
            $svg = str_replace(' role="img" aria-label="QOMIQ"', ' width="14" height="14" aria-hidden="true" focusable="false"', $svg);
        }

        if ($class !== '') {
            $svg = preg_replace('/^<svg /', '<svg class="'.e($class).'" ', $svg, 1) ?? $svg;
        }

        return new HtmlString($svg);
    }

    private static function file(string $file): string
    {
        return trim((string) file_get_contents(self::path($file)));
    }
}
