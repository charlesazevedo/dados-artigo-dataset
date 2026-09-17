<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0057
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 279-361
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Complex Method, Commented Out Code, Unnecessary Else, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function generateDocs($loadModels, $ignore = '')
{
    $output = "<?php\n\n// @formatter:off\n// phpcs:ignoreFile\n/**\n * A helper file for your Eloquent Models\n * Copy the phpDocs from this file to the correct Model,\n * And remove them from this file, to prevent double declarations.\n *\n * @author Barry vd. Heuvel <barryvdh@gmail.com>\n */\n\n\n";
    if (empty($loadModels)) {
        $models = $this->loadModels();
    } else {
        $models = [];
        foreach ($loadModels as $model) {
            $models = array_merge($models, explode(',', $model));
        }
    }
    $ignore = array_merge(explode(',', $ignore), $this->laravel['config']->get('ide-helper.ignored_models', []));
    foreach ($models as $name) {
        if (in_array($name, $ignore)) {
            if ($this->output->getVerbosity() >= OutputInterface::VERBOSITY_VERBOSE) {
                $this->comment("Ignoring model '{$name}'");
            }
            continue;
        }
        $this->properties = [];
        $this->methods = [];
        $this->foreignKeyConstraintsColumns = [];
        if (class_exists($name)) {
            try {
                // handle abstract classes, interfaces, ...
                $reflectionClass = new ReflectionClass($name);
                if (!$reflectionClass->isSubclassOf('Illuminate\Database\Eloquent\Model')) {
                    continue;
                }
                $this->comment("Loading model '{$name}'", OutputInterface::VERBOSITY_VERBOSE);
                if (!$reflectionClass->IsInstantiable()) {
                    // ignore abstract class or interface
                    continue;
                }
                $model = $this->laravel->make($name);
                $this->getPropertiesFromTable($model);
                if (method_exists($model, 'getCasts')) {
                    $this->castPropertiesType($model);
                }
                $this->getPropertiesFromMethods($model);
                $this->getSoftDeleteMethods($model);
                $this->getCollectionMethods($model);
                $this->getFactoryMethods($model);
                $this->runModelHooks($model);
                $output .= $this->createPhpDocs($name);
                $ignore[] = $name;
                $this->nullableColumns = [];
            } catch (Throwable $e) {
                $this->error('Exception: ' . $e->getMessage() . "\nCould not analyze class {$name}.\n\nTrace:\n" . $e->getTraceAsString());
            }
        }
    }
    return $output;
}
