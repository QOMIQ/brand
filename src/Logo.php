<?php

namespace Qomiq\Brand;

use Illuminate\Support\HtmlString;

/**
 * Loga z assets/logo/qq jako inline SVG (barva = currentColor, takže sedí na
 * světlém i tmavém pozadí) a favicon jako data URI (bez publikování souborů).
 */
final class Logo
{
    /** Počítadlo pro unikátní id masek, když je značka na stránce víckrát. */
    private static int $instance = 0;

    /** Značka QQ (dvě propletená Q). */
    public static function symbol(string $class = ''): HtmlString
    {
        // qq.svg nemá popisek a masky má jako id="a"/"b". Inline v HTML by se
        // id dvou značek (hlavička, credit) pletla, proto unikátní prefix.
        $prefix = 'qomiq-qq-'.++self::$instance.'-';
        $svg = (string) preg_replace(['/id="([ab])"/', '/url\(#([ab])\)/'], ['id="'.$prefix.'$1"', 'url(#'.$prefix.'$1)'], self::file('qq/qq.svg'));
        $svg = (string) preg_replace('/^<svg /', '<svg role="img" aria-label="QOMIQ" ', $svg, 1);

        return self::withClass($svg, $class);
    }

    /** Slovní značka QOMIQ. */
    public static function wordmark(string $class = ''): HtmlString
    {
        return self::withClass(self::file('qq/qomiq.svg'), $class);
    }

    /** Limetková dlaždice QQ jako na qomiq.cz, kreslená pro 16 px. */
    public static function faviconDataUri(): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode(self::file('qq/qq-dlazdice.svg'));
    }

    public static function path(string $file): string
    {
        return dirname(__DIR__).'/assets/logo/'.$file;
    }

    private static function withClass(string $svg, string $class): HtmlString
    {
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
