<?php

declare(strict_types=1);

use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withPaths([__DIR__ . '/Controller', __DIR__ . '/Tests'])
    ->withRootFiles()
    ->withPhpSets(php85: true)
    ->withPreparedSets(deadCode: true, codeQuality: true, typeDeclarations: true)
    ->withComposerBased(twig: true, phpunit: true, symfony: true)
    ->withAttributesSets()
;
