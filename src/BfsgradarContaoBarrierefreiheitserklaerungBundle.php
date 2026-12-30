<?php

declare(strict_types=1);

namespace Bfsgradar\ContaoBarrierefreiheitserklaerung;

use Bfsgradar\ContaoBarrierefreiheitserklaerung\Controller\ContentElement\ErklaerungController;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpKernel\Bundle\AbstractBundle;

final class BfsgradarContaoBarrierefreiheitserklaerungBundle extends AbstractBundle
{
    public function loadExtension(array $config, ContainerConfigurator $container, ContainerBuilder $builder): void
    {
        $container->services()
            ->set(ErklaerungController::class)
            ->autowire()
            ->autoconfigure()
        ;
    }
}
