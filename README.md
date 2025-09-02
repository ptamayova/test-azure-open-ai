# Using the Azure OpenAI test command

This project includes a console command that exercises Azure OpenAI via Neuron AI to demonstrate structured output.

- **Command name**: `app:test-azure-error`
- **Location**: `app/Console/Commands/TestAzureOpenAIError.php`

## Prerequisites

Ensure dependencies are installed and Sail is available:

```bash
composer install
```

## Run the command

```bash
php artisan app:test-azure-error
```

The command builds a small agent (`SalutationAgent`) that calls Azure OpenAI and prints a structured response to the console.
