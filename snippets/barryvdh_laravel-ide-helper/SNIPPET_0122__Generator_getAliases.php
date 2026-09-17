<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0122
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 294-332
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getAliases()
{
    // For Laravel, use the AliasLoader
    if (class_exists('Illuminate\Foundation\AliasLoader')) {
        return AliasLoader::getInstance()->getAliases();
    }
    $facades = ['App' => 'Illuminate\Support\Facades\App', 'Auth' => 'Illuminate\Support\Facades\Auth', 'Bus' => 'Illuminate\Support\Facades\Bus', 'DB' => 'Illuminate\Support\Facades\DB', 'Cache' => 'Illuminate\Support\Facades\Cache', 'Cookie' => 'Illuminate\Support\Facades\Cookie', 'Crypt' => 'Illuminate\Support\Facades\Crypt', 'Event' => 'Illuminate\Support\Facades\Event', 'Hash' => 'Illuminate\Support\Facades\Hash', 'Log' => 'Illuminate\Support\Facades\Log', 'Mail' => 'Illuminate\Support\Facades\Mail', 'Queue' => 'Illuminate\Support\Facades\Queue', 'Request' => 'Illuminate\Support\Facades\Request', 'Schema' => 'Illuminate\Support\Facades\Schema', 'Session' => 'Illuminate\Support\Facades\Session', 'Storage' => 'Illuminate\Support\Facades\Storage', 'Validator' => 'Illuminate\Support\Facades\Validator', 'Gate' => 'Illuminate\Support\Facades\Gate'];
    $facades = array_merge($facades, $this->config->get('app.aliases', []));
    // Only return the ones that actually exist
    return array_filter($facades, function ($alias) {
        return class_exists($alias);
    }, ARRAY_FILTER_USE_KEY);
}
