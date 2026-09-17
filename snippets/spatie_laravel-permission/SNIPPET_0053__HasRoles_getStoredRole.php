<?php
/**
 * spatie_laravel-permission:SNIPPET_0053
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 461-474
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getStoredRole($role): Role
{
    $role = enum_value($role);
    if (is_int($role) || PermissionRegistrar::isUid($role)) {
        return $this->getRoleClass()::findById($role, $this->getDefaultGuardName());
    }
    if (is_string($role)) {
        return $this->getRoleClass()::findByName($role, $this->getDefaultGuardName());
    }
    return $role;
}
