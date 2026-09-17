<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0099
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/MetaCommand.php
 * Linhas ......: 108-164
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Complex Method, Long Line, Unnecessary Else, Unused Formal Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Execute the console command.
 *
 * @return void
 */
public function handle()
{
    $ourAutoloader = $this->registerClassAutoloadExceptions();
    $bindings = [];
    foreach ($this->getAbstracts() as $abstract) {
        // Validator and seeder cause problems
        if (in_array($abstract, ['validator', 'seeder'])) {
            continue;
        }
        try {
            $concrete = $this->laravel->make($abstract);
            if ($concrete === null) {
                throw new RuntimeException("Cannot create instance for '{$abstract}', received 'null'");
            }
            $reflectionClass = new \ReflectionClass($concrete);
            if (is_object($concrete) && !$reflectionClass->isAnonymous() && $abstract !== get_class($concrete)) {
                $bindings[$abstract] = get_class($concrete);
            }
        } catch (\Throwable $e) {
            if ($this->output->getVerbosity() >= OutputInterface::VERBOSITY_VERBOSE) {
                $this->comment("Cannot make '{$abstract}': " . $e->getMessage());
            }
        }
    }
    $this->unregisterClassAutoloadExceptions($ourAutoloader);
    $configValues = $this->loadTemplate('configs')->pluck('value', 'name')->map(function ($value, $key) {
        return gettype($value);
    });
    $defaultUserModel = $this->config->get('auth.providers.users.model', $this->config->get('auth.model', 'App\User'));
    $content = $this->view->make('ide-helper::meta', ['bindings' => $bindings, 'methods' => $this->methods, 'configMethods' => $this->configMethods, 'configValues' => $configValues, 'expectedArgumentSets' => $this->getExpectedArgumentSets(), 'expectedArguments' => $this->getExpectedArguments(), 'userModel' => $defaultUserModel, 'userMethods' => $this->userMethods])->render();
    $filename = $this->option('filename');
    $written = $this->files->put($filename, $content);
    if ($written !== false) {
        $this->info("A new meta file was written to {$filename}");
    } else {
        $this->error("The meta file could not be created at {$filename}");
    }
}
