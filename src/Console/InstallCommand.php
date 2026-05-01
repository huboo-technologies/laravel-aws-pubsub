<?php

namespace PodPoint\AwsPubSub\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pubsub:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install the PubSubEventServiceProvider';

    /**
     * The fully-qualified class name of the service provider to register.
     */
    protected const PROVIDER_CLASS = 'App\\Providers\\PubSubEventServiceProvider';

    /**
     * Execute the console command.
     *
     * @return int|void
     */
    public function handle()
    {
        if (file_exists(app_path('Providers/PubSubEventServiceProvider.php'))) {
            $this->error('PubSubEventServiceProvider already exists!');

            return 1;
        }

        copy(
            __DIR__.'/../Sub/stubs/app/Providers/PubSubEventServiceProvider.php',
            app_path('Providers/PubSubEventServiceProvider.php')
        );

        $this->registerServiceProvider();

        $this->info('PubSubEventServiceProvider created successfully.');
    }

    /**
     * Register the service provider with the application's provider list.
     *
     * Since Laravel 11 the default skeleton uses bootstrap/providers.php; older
     * skeletons used config/app.php. We support only Laravel 12+ so we target
     * bootstrap/providers.php and warn the user otherwise.
     *
     * @return void
     */
    protected function registerServiceProvider(): void
    {
        $providersFile = base_path('bootstrap/providers.php');
        $providerClass = self::PROVIDER_CLASS;

        if (! file_exists($providersFile)) {
            $message = sprintf(
                'Could not auto-register the service provider: '.
                'bootstrap/providers.php was not found. '.
                'Please add %s::class to your service provider list manually.',
                $providerClass
            );
            $this->warn($message);

            return;
        }

        $contents = file_get_contents($providersFile);

        if (Str::contains($contents, $providerClass.'::class')) {
            return;
        }

        $closingBracket = strrpos($contents, '];');
        if ($closingBracket === false) {
            $message = sprintf(
                'Could not auto-register the service provider: '.
                'bootstrap/providers.php has an unexpected format. '.
                'Please add %s::class to it manually.',
                $providerClass
            );
            $this->warn($message);

            return;
        }

        $contents = substr_replace(
            $contents,
            '    '.$providerClass."::class,\n",
            $closingBracket,
            0
        );

        file_put_contents($providersFile, $contents);
    }
}
