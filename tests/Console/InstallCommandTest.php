<?php

namespace PodPoint\AwsPubSub\Tests\Console;

use PHPUnit\Framework\Attributes\Test;
use PodPoint\AwsPubSub\Tests\TestCase;

class InstallCommandTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();

        copy(base_path('bootstrap/providers.php'), base_path('bootstrap/providers.original'));
    }

    public function tearDown(): void
    {
        parent::tearDown();

        @unlink(app_path('Providers').'/PubSubEventServiceProvider.php');
        copy(base_path('bootstrap/providers.original'), base_path('bootstrap/providers.php'));
        @unlink(base_path('bootstrap/providers.original'));
    }

    #[Test]
    /** @test */
    public function it_installs_and_registers_the_service_provider()
    {
        $providerFile = app_path('Providers').'/PubSubEventServiceProvider.php';
        $providersList = base_path('bootstrap/providers.php');

        $this->assertFileDoesNotExist($providerFile);
        $this->assertStringNotContainsString(
            'PubSubEventServiceProvider::class',
            file_get_contents($providersList)
        );

        $this->artisan('pubsub:install')
            ->expectsOutput('PubSubEventServiceProvider created successfully.')
            ->assertExitCode(0);

        $this->assertFileExists($providerFile);
        $this->assertStringContainsString(
            'App\\Providers\\PubSubEventServiceProvider::class',
            file_get_contents($providersList)
        );
    }

    #[Test]
    /** @test */
    public function it_does_not_install_the_service_provider_if_already_existing()
    {
        $this->artisan('pubsub:install')->assertExitCode(0);

        $this->assertFileExists(app_path('Providers').'/PubSubEventServiceProvider.php');

        $this->artisan('pubsub:install')
            ->expectsOutput('PubSubEventServiceProvider already exists!')
            ->assertExitCode(1);

        $this->assertFileExists(app_path('Providers').'/PubSubEventServiceProvider.php');
    }
}
