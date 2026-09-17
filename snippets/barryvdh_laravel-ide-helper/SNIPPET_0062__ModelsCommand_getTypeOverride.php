<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0062
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 567-572
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the override type for the give type.
 *
 * @param string $type
 * @return string|null
 */
protected function getTypeOverride($type)
{
    $typeOverrides = $this->laravel['config']->get('ide-helper.type_overrides', []);
    return $typeOverrides[$type] ?? $type;
}
