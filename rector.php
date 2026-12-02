<?php

declare(strict_types=1);

use Rector\Caching\ValueObject\Storage\FileCacheStorage;
use Rector\Config\RectorConfig;
use Rector\Doctrine\Set\DoctrineSetList;
use Rector\Php80\Rector\Class_\ClassPropertyAssignToConstructorPromotionRector;

return RectorConfig::configure()
  ->withCache('./var/cache/rector', FileCacheStorage::class)
  ->withPaths([__DIR__ . '/src'])
  ->withImportNames()
  ->withParallel(timeoutSeconds: 180, jobSize: 10)
  ->withPhpSets()
  ->withSymfonyContainerXml(__DIR__ . '/var/cache/dev/App_KernelDevDebugContainer.xml')
  ->withSymfonyContainerPhp(__DIR__ . '/tests/rector/symfony-container.php')
  ->withPreparedSets(
    typeDeclarations: true,
  )
  ->withComposerBased(
    twig: true,
    doctrine: true,
    phpunit: true,
    symfony: true,
  )
  ->withSets([
    DoctrineSetList::DOCTRINE_CODE_QUALITY,
  ])
  ->withSkip([
    ClassPropertyAssignToConstructorPromotionRector::class, // Messes up the annotations
  ]);
