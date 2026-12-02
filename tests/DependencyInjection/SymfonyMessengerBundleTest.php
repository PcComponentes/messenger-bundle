<?php
declare(strict_types=1);

namespace PcComponentes\SymfonyMessengerBundle\Tests\DependencyInjection;

use PcComponentes\SymfonyMessengerBundle\Serializer\AggregateMessageSerializer;
use PcComponentes\SymfonyMessengerBundle\Serializer\SimpleMessageSerializer;
use PcComponentes\SymfonyMessengerBundle\SymfonyMessengerBundle;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;

final class SymfonyMessengerBundleTest extends TestCase
{
    public function testRegistersBothSerializersWithDefaultConfiguration(): void
    {
        $container = new ContainerBuilder();
        $container->setParameter('kernel.project_dir', \dirname(__DIR__, 2));

        $bundle = new SymfonyMessengerBundle();
        $bundle->getContainerExtension()->load([], $container);
        $bundle->build($container);
        $container->setAlias('test.aggregate_serializer', 'pccom.messenger_bundle.aggregate_message.serializer')->setPublic(true);
        $container->setAlias('test.simple_serializer', 'pccom.messenger_bundle.simple_message.serializer')->setPublic(true);
        $container->compile();

        self::assertInstanceOf(AggregateMessageSerializer::class, $container->get('test.aggregate_serializer'));
        self::assertInstanceOf(SimpleMessageSerializer::class, $container->get('test.simple_serializer'));
    }
}
