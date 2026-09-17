<?php
/**
 * spatie_laravel-permission:SNIPPET_0041
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 44-51
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getRoleClass(): string
{
    if (!$this->roleClass) {
        $this->roleClass = app(PermissionRegistrar::class)->getRoleClass();
    }
    return $this->roleClass;
}
