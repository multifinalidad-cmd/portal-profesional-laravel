<?php

namespace App\Support;

use Symfony\Component\HtmlSanitizer\HtmlSanitizer;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerAction;
use Symfony\Component\HtmlSanitizer\HtmlSanitizerConfig;

/**
 * Limpia el HTML del editor de artículos con una lista blanca de etiquetas y
 * esquemas de enlace. El contenido del CMS nunca se confía: se sanea al guardar
 * y otra vez al renderizar, para cubrir registros editados fuera del panel.
 */
class ContentSanitizer
{
    private ?HtmlSanitizer $sanitizer = null;

    public function clean(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        return $this->sanitizer()->sanitize($html);
    }

    private function sanitizer(): HtmlSanitizer
    {
        if ($this->sanitizer instanceof HtmlSanitizer) {
            return $this->sanitizer;
        }

        $config = (new HtmlSanitizerConfig)
            ->allowSafeElements()
            ->defaultAction(HtmlSanitizerAction::Block)
            ->allowLinkSchemes(['http', 'https', 'mailto'])
            ->allowRelativeLinks()
            ->forceHttpsUrls()
            ->forceAttribute('a', 'rel', 'noopener noreferrer')
            ->dropElement('script')
            ->dropElement('style')
            ->dropElement('iframe')
            ->dropElement('object')
            ->dropElement('embed')
            ->dropElement('svg')
            ->dropElement('math')
            ->dropElement('form')
            ->dropElement('input')
            ->dropElement('textarea')
            ->dropElement('select')
            ->dropElement('button')
            ->dropElement('img')
            ->dropElement('picture')
            ->dropElement('video')
            ->dropElement('audio')
            ->dropElement('source')
            ->withMaxInputLength(200000);

        return $this->sanitizer = new HtmlSanitizer($config);
    }
}
