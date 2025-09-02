<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use NeuronAI\Agent;
use NeuronAI\Chat\Messages\UserMessage;
use NeuronAI\Providers\AIProviderInterface;
use NeuronAI\Providers\OpenAI\AzureOpenAI;
use NeuronAI\StructuredOutput\SchemaProperty;

class Salutation
{
    #[SchemaProperty(description: 'The user name.', required: true)]
    public string $name;

    #[SchemaProperty(description: 'What the user love to eat.', required: false)]
    public string $preference;
}

class SalutationAgent extends Agent
{
    protected function provider(): AIProviderInterface
    {
        return new AzureOpenAI(
            key: config('azure-open-ai.api_key'),
            endpoint: config('azure-open-ai.endpoint'),
            model: config('azure-open-ai.model'),
            version: config('azure-open-ai.version'),
        );
    }

    public function instructions(): string
    {
        return 'You are a helpful assistant that say hello to the user';
    }
}

class TestAzureOpenAIError extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-azure-error';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agent = new SalutationAgent;

        $response = $agent->structured(
            new UserMessage('Hello, how are you?'),
            Salutation::class,
        );

        $this->info($response);
    }
}
