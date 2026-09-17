<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0106
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Listeners/GenerateModelHelper.php
 * Linhas ......: 40-51
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Handle the event.
 *
 * @param  CommandFinished  $event
 */
public function handle(CommandFinished $event)
{
    if (!self::$shouldRun) {
        return;
    }
    self::$shouldRun = false;
    foreach ($this->config->get('ide-helper.post_migrate', []) as $command) {
        $this->artisan->call($command, [], $event->output);
    }
}
