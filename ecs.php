<?php

declare(strict_types=1);

use PhpCsFixer\Fixer\Import\NoUnusedImportsFixer;
use Symplify\EasyCodingStandard\Config\ECSConfig;

return ECSConfig::configure()
    ->withPaths([__DIR__ . '/Controller', __DIR__ . '/Tests'])
    ->withRootFiles()
    ->withRules([NoUnusedImportsFixer::class])
    ->withPreparedSets(common: true, psr12: true, perCs: true, cleanCode: true)
;
