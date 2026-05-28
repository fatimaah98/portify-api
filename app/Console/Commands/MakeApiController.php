<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeApiController extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:api-controller
                            {name : The controller name (e.g., API/V1/Panel/Category)}
                            {--force : Overwrite existing files}';


    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a complete API controller with services and requests';
    protected string $originalName;
    protected string $basePath;
    protected string $baseNamespace;
    protected string $controllerName;
    protected string $modelName;
    protected string $modelVariable;
    protected string $routePath;

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->originalName = $this->argument('name');
        $this->parseName();
        $this->info(
            "$this->originalName,
            $this->basePath,
            $this->baseNamespace,
            $this->controllerName,
            $this->modelName,
            $this->modelVariable,
            $this->routePath"
        );
        $this->info("Generating API Controller Structure for: {$this->modelName}");
        $this->createControllers();
        $this->createRequests();
        $this->createServices();
        $this->makeDTOs();
    }

    protected function createControllers(): void
    {
        $actions = [
            "create" => "{$this->basePath}/{$this->controllerName}/Create{$this->controllerName}Controller",
            "update" => "{$this->basePath}/{$this->controllerName}/Update{$this->controllerName}Controller",
            "delete" => "{$this->basePath}/{$this->controllerName}/Delete{$this->controllerName}Controller",
            "list" => "{$this->basePath}/{$this->controllerName}/{$this->controllerName}ListController",
        ];
        foreach ($actions as $key => $action) {
            $this->call("make:controller", [
                "name" => $action,
                "--invokable" => true
            ]);
        }
    }

    protected function createRequests(): void
    {
        $actions = [
            "update" => "{$this->basePath}/{$this->controllerName}/Update{$this->controllerName}Request",
            "create" => "{$this->basePath}/{$this->controllerName}/Create{$this->controllerName}Request",
        ];
        foreach ($actions as $key => $action) {
            $this->call("make:request", [
                "name" => $action,
            ]);
        }
    }

    protected function createServices(): void
    {
        $segments = explode("/", $this->basePath);
        $last = last($segments);
        $services = [
            "create" => "Services/{$last}/{$this->controllerName}/Create{$this->controllerName}Service",
            "update" => "Services/{$last}/{$this->controllerName}/Update{$this->controllerName}Service",
            "delete" => "Services/{$last}/{$this->controllerName}/Delete{$this->controllerName}Service",
            "list" => "Services/{$last}/{$this->controllerName}/{$this->controllerName}ListService",
        ];
        foreach ($services as $key => $service) {
            $this->call("make:class", [
                'name' => $service,
            ]);
        }
    }

    protected function makeDTOs(): void
    {
        $segments = explode("/", $this->basePath);
        $last = last($segments);
        $DTOs = [
            "create" => "{$last}/{$this->controllerName}/Create{$this->controllerName}Data",
            "update" => "{$last}/{$this->controllerName}/Update{$this->controllerName}Data",
        ];
        foreach ($DTOs as $dto) {
            $this->call("make:data", [
                "name" => $dto
            ]);
        }
    }

    protected function parseName(): void
    {
        $parts = explode("/", $this->originalName);
        $this->controllerName = end($parts);
        $this->modelName = Str::singular($this->controllerName);
        $this->modelVariable = Str::camel($this->modelName);
        array_pop($parts);
        $this->basePath = implode("/", $parts);
        $namespaceParts = array_map(function ($part) {
            return Str::studly($part);
        }, $parts);
        $this->baseNamespace = implode('\\', $namespaceParts);
        $routeParts = array_map(function ($part) {
            return Str::kebab($part);
        }, $parts);
        $this->routePath = implode("/", $routeParts);
    }
}
