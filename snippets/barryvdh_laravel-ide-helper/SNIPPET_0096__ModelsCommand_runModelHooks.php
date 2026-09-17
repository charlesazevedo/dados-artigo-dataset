<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0096
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1864-1879
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param Model $model
 * @throws \Illuminate\Contracts\Container\BindingResolutionException
 * @throws \RuntimeException
 */
protected function runModelHooks($model): void
{
    $hooks = $this->laravel['config']->get('ide-helper.model_hooks', []);
    foreach ($hooks as $hook) {
        $hookInstance = $this->laravel->make($hook);
        if (!$hookInstance instanceof ModelHookInterface) {
            throw new \RuntimeException('Your IDE helper model hook must implement Barryvdh\LaravelIdeHelper\Contracts\ModelHookInterface');
        }
        $hookInstance->run($this, $model);
    }
}
