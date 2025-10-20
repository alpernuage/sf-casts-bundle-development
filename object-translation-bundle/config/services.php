<?php

namespace Symfony\Component\DependencyInjection\Loader\Configurator;

use Alp\ObjectTranslationBundle\ObjectTranslator;

return static function (ContainerConfigurator $container): void {
    $container->services()
        ->set('alp.object_translator', ObjectTranslator::class)
        ->args([
            service('translation.locale_switcher'),
            param('kernel.default_locale'),
            abstract_arg('translation class'),
            service('doctrine'),
        ])
        ->alias(ObjectTranslator::class, 'alp.object_translator')
    ;
};
