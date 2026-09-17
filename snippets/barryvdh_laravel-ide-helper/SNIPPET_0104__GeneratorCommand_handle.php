<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0104
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/GeneratorCommand.php
 * Linhas ......: 78-133
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Complex Method, Static Coupling, Other, Type Inconsistency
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
    if (file_exists(base_path() . '/vendor/compiled.php') || file_exists(base_path() . '/bootstrap/cache/compiled.php') || file_exists(base_path() . '/storage/framework/compiled.php')) {
        $this->error('Error generating IDE Helper: first delete your compiled file (php artisan clear-compiled)');
        return;
    }
    $filename = $this->argument('filename');
    // Add the php extension if missing
    // This is a backwards-compatible shim and can be removed in the future
    if (substr($filename, -4, 4) !== '.php') {
        $filename .= '.php';
    }
    if ($this->option('memory')) {
        $this->useMemoryDriver();
    }
    $helpers = '';
    if ($this->option('helpers') || $this->config->get('ide-helper.include_helpers')) {
        foreach ($this->config->get('ide-helper.helper_files', []) as $helper) {
            if (file_exists($helper)) {
                $helpers .= str_replace(['<?php', '?>'], '', $this->files->get($helper));
            }
        }
    } else {
        $helpers = '';
    }
    $generator = new Generator($this->config, $this->view, $this->getOutput(), $helpers);
    if ($this->option('eloquent')) {
        $content = $generator->generateEloquent();
    } else {
        $content = $generator->generate();
    }
    $written = $this->files->put($filename, $content);
    if ($written !== false) {
        $this->info("A new helper file was written to {$filename}");
        if ($this->option('write_mixins')) {
            Eloquent::writeEloquentModelHelper($this, $this->files);
        }
    } else {
        $this->error("The helper file could not be created at {$filename}");
    }
}
