<?php

declare(strict_types=1);

namespace Runalyze\Bundle\GlossaryBundle\Tests\Fixtures;

use Runalyze\Bundle\GlossaryBundle\Controller\DefaultController;
use Runalyze\Bundle\GlossaryBundle\GlossaryBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Bundle\TwigBundle\TwigBundle;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

/**
 * Provides what the bundle expects from Runalyze: both layouts and the shared translations.
 */
final class TestKernel extends Kernel
{
    use MicroKernelTrait;

    public function registerBundles(): iterable
    {
        yield new FrameworkBundle();
        yield new TwigBundle();
        yield new GlossaryBundle();
    }

    public function getProjectDir(): string
    {
        return dirname(__DIR__, 2);
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', [
            'secret' => 'test',
            'test' => true,
            'default_locale' => 'en',
            'enabled_locales' => ['en', 'de', 'fr'],
            'set_locale_from_accept_language' => true,
            'translator' => [
                'fallbacks' => ['en'],
                'paths' => ['%kernel.project_dir%/vendor/runalyze/translations/xlf'],
            ],
        ]);
        $container->extension('twig', [
            'default_path' => __DIR__ . '/templates',
            'strict_variables' => true,
        ]);
        $container->services()
            ->defaults()
            ->autowire()
            ->autoconfigure()
            ->load('Runalyze\Bundle\GlossaryBundle\Controller\\', '%kernel.project_dir%/Controller');
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->import(DefaultController::class, 'attribute')->prefix('/glossary');
    }
}
