<?php

namespace App\Support;

use HTMLPurifier;
use HTMLPurifier_Config;
use Illuminate\Support\Facades\File;

class RichTextSanitizer
{
    public static function clean(?string $html): string
    {
        if (! $html) {
            return '';
        }

        $cachePath = storage_path('framework/cache/htmlpurifier');

        File::ensureDirectoryExists($cachePath);

        $config = HTMLPurifier_Config::createDefault();

        $config->set(
            'HTML.Allowed',
            'p[class],br,strong,b,em,i,u,s,del,blockquote[class],h1[class],h2[class],h3[class],ul,ol,li[class],a[href|title|target|rel],img[src|alt|width|height],span[class],hr'
        );

        $config->set('Attr.AllowedClasses', [
            'ql-align-center',
            'ql-align-right',
            'ql-align-justify',
            'ql-indent-1',
            'ql-indent-2',
            'ql-indent-3',
            'ql-indent-4',
        ]);

        $config->set('URI.AllowedSchemes', [
            'http' => true,
            'https' => true,
        ]);

        $config->set('HTML.TargetBlank', true);
        $config->set('Cache.SerializerPath', $cachePath);

        $purifier = new HTMLPurifier($config);

        return $purifier->purify($html);
    }
}