<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0113
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/IdeHelperServiceProvider.php
 * Linhas ......: 31-52
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Bootstrap the application events.
 *
 * @return void
 */
public function boot()
{
    if (!$this->app->runningUnitTests() && $this->app['config']->get('ide-helper.post_migrate', [])) {
        $this->app['events']->listen(CommandFinished::class, GenerateModelHelper::class);
        $this->app['events']->listen(MigrationsEnded::class, function () {
            GenerateModelHelper::$shouldRun = true;
        });
    }
    if ($this->app->has('view')) {
        $viewPath = __DIR__ . '/../resources/views';
        $this->loadViewsFrom($viewPath, 'ide-helper');
    }
    $configPath = __DIR__ . '/../config/ide-helper.php';
    if (function_exists('config_path')) {
        $publishPath = config_path('ide-helper.php');
    } else {
        $publishPath = base_path('config/ide-helper.php');
    }
    $this->publishes([$configPath => $publishPath], 'config');
}
