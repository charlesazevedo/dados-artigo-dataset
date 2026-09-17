<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0102
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/MetaCommand.php
 * Linhas ......: 362-375
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getEnv()
{
    $envPath = base_path('.env');
    if (!file_exists($envPath)) {
        return [];
    }
    $parser = new Parser();
    $entries = $parser->parse(file_get_contents($envPath));
    return collect($entries)->map(function (Entry $entry) {
        return $entry->getName();
    });
}
