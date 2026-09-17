<?php
/**
 * spatie_laravel-permission:SNIPPET_0058
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 61-78
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getWildcardClass(): string
{
    if (!is_null($this->wildcardClass)) {
        return $this->wildcardClass;
    }
    $this->wildcardClass = '';
    if (Config::wildcardPermissionsEnabled()) {
        $this->wildcardClass = Config::wildcardPermissionClass();
        if (!is_subclass_of($this->wildcardClass, Wildcard::class)) {
            throw WildcardPermissionNotImplementsContract::create();
        }
    }
    return $this->wildcardClass;
}
