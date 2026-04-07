<?php

declare(strict_types=1);

namespace App\DependencyInjection\Compiler;

use App\Enum\NbpResponseFormat;
use App\Service\Api\NbpApi;
use InvalidArgumentException;
use Symfony\Component\DependencyInjection\Compiler\CompilerPassInterface;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Reference;

class NbpApiLoaderPass implements CompilerPassInterface
{
    public const string LOADER_TAG = 'app.nbp_api_loader';

    public function process(ContainerBuilder $container): void
    {
        if (!$container->hasDefinition(NbpApi::class)) {
            return;
        }

        $definition = $container->findDefinition(NbpApi::class);

        foreach ($container->findTaggedServiceIds(self::LOADER_TAG) as $serviceId => $tags) {
            foreach ($tags as $tag) {
                $format = $tag['format'] ?? null;
                if (!is_string($format) || $format === '') {
                    throw new InvalidArgumentException(sprintf(
                        'Service "%s" tagged as "%s" must define a non-empty "format" attribute.',
                        $serviceId,
                        self::LOADER_TAG,
                    ));
                }

                $definition->addMethodCall('addLoader', [
                    new Reference($serviceId),
                    NbpResponseFormat::from($format),
                ]);
            }
        }
    }
}
