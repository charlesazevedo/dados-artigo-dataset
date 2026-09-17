<?php
/**
 * spatie_laravel-permission:SNIPPET_0013
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestModels/Role.php
 * Linhas ......: 22-31
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getNameAttribute(): \BackedEnum|string
{
    $name = $this->attributes['name'];
    if (str_contains($name, 'casted_enum')) {
        return TestRolePermissionsEnum::from($name);
    }
    return $name;
}
