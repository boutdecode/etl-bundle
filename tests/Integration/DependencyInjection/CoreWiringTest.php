<?php

declare(strict_types=1);

namespace BoutDeCode\ETLBundle\Tests\Integration\DependencyInjection;

use BoutDeCode\ETLBundle\CQS\Infrastructure\Instrumentation\Logger as CqsLogger;
use BoutDeCode\ETLBundle\CQS\Infrastructure\Messenger\MessengerCommandBus;
use BoutDeCode\ETLBundle\CQS\Infrastructure\Messenger\MessengerQueryBus;
use BoutDeCode\ETLBundle\Run\Infrastructure\Instrumentation\Logger as RunLogger;
use BoutDeCode\ETLBundle\Run\Infrastructure\Scheduler\ETLScheduler;
use BoutDeCode\ETLBundle\Run\Infrastructure\Workflow\PipelineStateMachine;
use BoutDeCode\ETLCoreBundle\CQS\Application\Instrumentation\Logger as CqsLoggerInterface;
use BoutDeCode\ETLCoreBundle\CQS\Application\Operation\Command\CommandBus;
use BoutDeCode\ETLCoreBundle\CQS\Application\Operation\Query\QueryBus;
use BoutDeCode\ETLCoreBundle\Notifications\Domain\Resolver\NotificationProviderResolver;
use BoutDeCode\ETLCoreBundle\Run\Domain\Instrumentation\Logger as RunLoggerInterface;
use BoutDeCode\ETLCoreBundle\Run\Domain\Workflow\PipelineWorkflow;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

/**
 * The etl-core interfaces and the adapters of this bundle live in different namespaces,
 * so Symfony cannot alias them on its own: this checks that the wiring is explicit.
 */
final class CoreWiringTest extends KernelTestCase
{
    protected function setUp(): void
    {
        self::bootKernel([
            'debug' => false,
            'environment' => 'test',
        ]);
    }

    public function testBusesAreAliasedToTheMessengerAdapters(): void
    {
        $container = self::getContainer();

        self::assertInstanceOf(MessengerCommandBus::class, $container->get(CommandBus::class));
        self::assertInstanceOf(MessengerQueryBus::class, $container->get(QueryBus::class));
    }

    public function testLoggerInterfacesAreAliasedToTheAdapters(): void
    {
        $container = self::getContainer();

        self::assertInstanceOf(CqsLogger::class, $container->get(CqsLoggerInterface::class));
        self::assertInstanceOf(RunLogger::class, $container->get(RunLoggerInterface::class));
    }

    public function testSchedulerRegistersTheRecurringMessages(): void
    {
        $scheduler = self::getContainer()->get(ETLScheduler::class);

        self::assertInstanceOf(ETLScheduler::class, $scheduler);
        self::assertCount(3, $scheduler->getSchedule()->getRecurringMessages());
    }

    public function testPipelineWorkflowIsAliasedToTheStateMachine(): void
    {
        self::assertInstanceOf(PipelineStateMachine::class, self::getContainer()->get(PipelineWorkflow::class));
    }

    public function testEmailNotificationProviderIsResolvable(): void
    {
        $resolver = self::getContainer()->get(NotificationProviderResolver::class);

        self::assertInstanceOf(NotificationProviderResolver::class, $resolver);
        $provider = $resolver->resolve('email');
        self::assertNotNull($provider);
        self::assertSame('email', $provider->getCode());
    }

    public function testExecuteWorkflowCommandIsRegistered(): void
    {
        $application = new Application(self::$kernel ?? self::bootKernel());

        self::assertTrue($application->has('etl:workflow:execute'));
    }
}
