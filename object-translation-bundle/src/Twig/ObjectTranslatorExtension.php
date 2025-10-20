<?php

namespace Alp\ObjectTranslationBundle\Twig;

use Alp\ObjectTranslationBundle\ObjectTranslator;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * @internal
 */
class ObjectTranslatorExtension extends AbstractExtension
{
    public function getFilters(): array
    {
        return [
            new TwigFilter('translate_object', [ObjectTranslator::class, 'translate']),
        ];
    }
}
