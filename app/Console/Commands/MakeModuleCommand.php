<?php

namespace App\Console\Commands;

use Illuminate\Filesystem\Filesystem;
use Nwidart\Modules\Commands\ModuleMakeCommand;

class MakeModuleCommand extends ModuleMakeCommand
{
    public function handle(): int
    {
        $names = $this->argument('name');

        $resultCode = parent::handle();

        $success = 0 === $resultCode;

        if ($success) {
            /** @var Filesystem $fileSystem */
            $fileSystem = $this->laravel['files'];

            $contractDir = app()->path() . '/Contracts';
            $facadeDir   = app()->path() . '/Support/Facades';

            foreach ($names as $name) {
                $name = "{$name}Module";

                if (!$fileSystem->exists("$contractDir/$name")) {
                    if ($fileSystem->makeDirectory("$contractDir/$name", 0755, true)) {
                        if (config('modules.stubs.gitkeep')) {
                            $fileSystem->put("$contractDir/$name" . '/.gitkeep', '');
                        }
                    } else {
                        $this->error("Can't create folder: $contractDir/$name");
                    }
                }

                if (!$fileSystem->exists("$facadeDir/$name")) {
                    if ($fileSystem->makeDirectory("$facadeDir/$name", 0755, true)) {
                        if (config('modules.stubs.gitkeep')) {
                            $fileSystem->put("$facadeDir/$name" . '/.gitkeep', '');
                        }
                    } else {
                        $this->error("Can't create folder: $facadeDir/$name");
                    }
                }
            }
        }

        return $resultCode;
    }
}
