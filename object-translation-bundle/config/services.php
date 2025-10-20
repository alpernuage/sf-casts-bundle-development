<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Alp\ObjectTranslationBundle\ObjectTranslator;
use Alp\ObjectTranslationBundle\Twig\ObjectTranslatorExtension;

return static function (ContainerConfigurator $container): void {
    $container->services()
        ->set('alp.object_translator', ObjectTranslator::class)
        ->args([
            service('translation.locale_switcher'),
            param('kernel.default_locale'),
            abstract_arg('translation class'),
            service('doctrine'),
            service('cache.app'),
        ])
        ->tag('twig.runtime')
        ->alias(ObjectTranslator::class, 'alp.object_translator')
        ->set('.alp.object_translator.twig_extension', ObjectTranslatorExtension::class)
        ->tag('twig.extension')
    ;
};
