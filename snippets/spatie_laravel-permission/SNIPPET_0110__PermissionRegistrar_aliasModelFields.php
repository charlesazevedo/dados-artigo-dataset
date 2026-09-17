<?php
/**
 * spatie_laravel-permission:SNIPPET_0110
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 309-321
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Array for cache alias
 */
private function aliasModelFields(Model $newKeys): void
{
    $i = 0;
    $alphas = !count($this->alias) ? range('a', 'h') : range('j', 'p');
    foreach (array_keys($newKeys->getAttributes()) as $value) {
        if (!isset($this->alias[$value])) {
            $this->alias[$value] = $alphas[$i++] ?? $value;
        }
    }
    $this->alias = array_diff_key($this->alias, array_flip($this->except));
}
