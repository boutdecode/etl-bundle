<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Integration\Minimal;

use BoutDeCode\ETLBundle\Core\Infrastructure\Persistence\ORM\Repository\PipelineRepository;
use BoutDeCode\ETLBundle\CQS\Infrastructure\Messenger\MessengerCommandBus;
use BoutDeCode\ETLBundle\Run\Infrastructure\Scheduler\CronExpressionScheduler;
use BoutDeCode\ETLBundle\Run\Infrastructure\Workflow\PipelineStateMachine;
use BoutDeCode\ETLCoreBundle\CQS\Application\Operation\Command\CommandBus;
use BoutDeCode\ETLCoreBundle\Run\Domain\Scheduler\ExpressionScheduler;
use BoutDeCode\ETLCoreBundle\Run\Domain\Workflow\PipelineWorkflow;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

final class WithoutDoctrineTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return MinimalKernel::class;
    }

    protected function setUp(): void
    {
        self::bootKernel([
            'debug' => false,
            'environment' => 'test',
        ]);
    }

    public function testTheBundleBootsWithoutDoctrineNorApiPlatform(): void
    {
        $container = self::getContainer();

        self::assertFalse($container->getParameter('boutdecode_etl.doctrine.enabled'));
        self::assertFalse($container->getParameter('boutdecode_etl.api.enabled'));
        self::assertFalse($container->has(PipelineRepository::class));
    }

    public function testTheAdaptersStillWorkOnTheApplicationPersistence(): void
    {
        $container = self::getContainer();

        self::assertInstanceOf(MessengerCommandBus::class, $container->get(CommandBus::class));
        self::assertInstanceOf(PipelineStateMachine::class, $container->get(PipelineWorkflow::class));
        self::assertInstanceOf(CronExpressionScheduler::class, $container->get(ExpressionScheduler::class));
    }
}
