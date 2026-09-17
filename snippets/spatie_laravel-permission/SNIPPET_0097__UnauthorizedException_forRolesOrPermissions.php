<?php
/**
 * spatie_laravel-permission:SNIPPET_0097
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Exceptions/UnauthorizedException.php
 * Linhas ......: 43-55
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function forRolesOrPermissions(array $rolesOrPermissions): static
{
    $message = __('User does not have any of the necessary access rights.');
    if (Config::displayPermissionInException() && Config::displayRoleInException()) {
        $message .= ' ' . __('Necessary roles or permissions are :values', ['values' => implode(', ', $rolesOrPermissions)]);
    }
    $exception = new static(403, $message, null, []);
    $exception->requiredPermissions = $rolesOrPermissions;
    return $exception;
}
