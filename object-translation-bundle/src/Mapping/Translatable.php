<?php

namespace Alp\ObjectTranslationBundle\Mapping;

#[\Attribute(\Attribute::TARGET_CLASS)]
final class Translatable
{
    public function __construct(
        public string $name,
    ) {
    }
}
