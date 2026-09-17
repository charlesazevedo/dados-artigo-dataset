<?php
/**
 * spatie_laravel-permission:SNIPPET_0073
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 429-434
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function forgetWildcardPermissionIndex(): void
{
    app(PermissionRegistrar::class)->forgetWildcardPermissionIndex($this instanceof Role ? null : $this);
}
