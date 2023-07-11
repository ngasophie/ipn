<?php

namespace App\Console\Commands\MakeFiles;

use Illuminate\Console\GeneratorCommand;
use Illuminate\Support\Str;

class ServiceCommandGenerator extends GeneratorCommand
{
    protected $name        = 'make:service';
    protected $description = 'Create a new service class';
    protected $type        = 'Service';

    /**
     * Get the stub file for the generator.
     *
     * @return string
     */
    protected function getStub()
    {
        return __DIR__ . '/GenTplFiles/service.stub';
    }

    /**
     * Get the default namespace for the class.
     *
     * @param string $rootNamespace
     *
     * @return string
     */
    protected function getDefaultNamespace($rootNamespace)
    {
        return $rootNamespace.'\Services';
    }

    /**
     * @param string $name
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     *
     * @return string
     */
    protected function buildClass($name)
    {
        $stub = $this->files->get($this->getStub());

        return $this->replaceNamespace($stub, $name)
            ->replaceModel($stub, $name)
            ->replaceRepository($stub, $name)
            ->replaceClass($stub, $name);
    }

    //    /**
    //     * Get the full namespace for a given class, without the class name.
    //     *
    //     * @param  string  $name
    //     * @return string
    //     */
    //    protected function getNamespace($name)
    //    {
    //        return 'App\Repositories\\' . trim($this->argument('name'));
    //    }

    /**
     * Get the destination class path.
     *
     * @param string $name
     *
     * @return string
     */
    protected function getPath($name)
    {
        $path = $this->laravel['path'].'/Services/'.trim($this->argument('name')). '/' .$this->getNameInput().'.php';
        $this->info('Create '. $path . ' successfully created');

        return $path;
    }

    /**
     * Get the desired class name from the input.
     *
     * @return string
     */
    protected function getNameInput()
    {
        return trim($this->argument('name')). 'Service';
    }

    /**
     * Replace the namespace for the given stub.
     *
     * @param string $stub
     * @param string $name
     *
     * @return $this
     */
    protected function replaceNamespace(&$stub, $name)
    {
        $searches = [
            ['DummyNamespace', 'DummyRootNamespace', 'NamespacedDummyUserModel'],
            ['{{ namespace }}', '{{ rootNamespace }}', '{{ namespacedUserModel }}'],
            ['{{namespace}}', '{{rootNamespace}}', '{{namespacedUserModel}}'],
        ];

        $model = str_replace('Service', '', $this->getNameInput());

        foreach ($searches as $search) {
            $stub = str_replace(
                $search,
                [$this->getNamespace($name) . '\\' . $model, $this->rootNamespace(), $this->userProviderModel()],
                $stub
            );
        }

        return $this;
    }

    private function replaceModel(&$stub, $name)
    {
        $model = str_replace('Service', '', $this->getNameInput());

        $model_namespace = $this->getModelNamespace(). $model;

        $stub = str_replace('DummyModelNamespace', $model_namespace, $stub);

        $stub = str_replace('DummyModelParameter', Str::camel($model), $stub);

        $stub = str_replace('DummyModel', $model, $stub);

        return $this;
    }

    private function getModelNamespace()
    {
        return 'App\\Models\\';
    }

    private function replaceRepository(&$stub, $name)
    {
        $model = str_replace('Service', '', $this->getNameInput());

        $repository = $model . 'Repository';

        $repository_namespace = $this->getRepositoryNameSpace() .  $model . '\\' . $repository;

        $stub = str_replace('DummyRepositoryNamespace', $repository_namespace, $stub);

        $stub = str_replace('DummyRepositoryParameter', Str::camel($repository), $stub);

        $stub = str_replace('DummyRepository', $repository, $stub);

        return $this;
    }

    private function getRepositoryNameSpace()
    {
        return 'App\\Repositories\\';
    }
}
