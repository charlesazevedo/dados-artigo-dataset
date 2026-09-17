<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0056
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 167-235
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Complex Method, Static Coupling, Long Line, Unnecessary Else, Type Inconsistency, Excessive Method Length (EML)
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
    $this->filename = $this->laravel['config']->get('ide-helper.models_filename', '_ide_helper_models.php');
    $filename = $this->option('filename') ?? $this->filename;
    $this->write = $this->option('write');
    $this->write_mixin = $this->option('write-mixin');
    $this->dirs = array_merge($this->laravel['config']->get('ide-helper.model_locations', []), $this->option('dir'));
    $model = $this->argument('model');
    $ignore = $this->option('ignore');
    $this->reset = $this->option('reset');
    $this->phpstorm_noinspections = $this->option('phpstorm-noinspections');
    $this->write_model_magic_where = $this->laravel['config']->get('ide-helper.write_model_magic_where', true);
    $this->write_model_external_builder_methods = $this->laravel['config']->get('ide-helper.write_model_external_builder_methods', true);
    $this->write_model_relation_count_properties = $this->laravel['config']->get('ide-helper.write_model_relation_count_properties', true);
    $this->write_model_relation_exists_properties = $this->laravel['config']->get('ide-helper.write_model_relation_exists_properties', false);
    $this->write = $this->write_mixin ? true : $this->write;
    //If filename is default and Write is not specified, ask what to do
    if (!$this->write && $filename === $this->filename && !$this->option('nowrite')) {
        if ($this->confirm("Do you want to overwrite the existing model files? Choose no to write to {$filename} instead")) {
            $this->write = true;
        }
    }
    $this->dateClass = class_exists(\Illuminate\Support\Facades\Date::class) ? '\\' . get_class(\Illuminate\Support\Facades\Date::now()) : '\Illuminate\Support\Carbon';
    $content = $this->generateDocs($model, $ignore);
    if (!$this->write || $this->write_mixin) {
        $written = $this->files->put($filename, $content);
        if ($written !== false) {
            $this->info("Model information was written to {$filename}");
        } else {
            $this->error("Failed to write model information to {$filename}");
        }
    }
    $helperFilename = $this->config->get('ide-helper.filename');
    $writeHelper = $this->option('write-eloquent-helper');
    if (!$writeHelper && !$this->files->exists($helperFilename) && ($this->write || $this->write_mixin)) {
        if ($this->confirm("{$helperFilename} does not exist.\n            Do you want to generate a minimal helper to generate the Eloquent methods?")) {
            $writeHelper = true;
        }
    }
    if ($writeHelper) {
        $generator = new Generator($this->config, $this->view, $this->getOutput());
        $content = $generator->generateEloquent();
        $written = $this->files->put($helperFilename, $content);
        if ($written !== false) {
            $this->info("Eloquent helper was written to {$helperFilename}");
        } else {
            $this->error("Failed to write eloquent helper to {$helperFilename}");
        }
    }
}
