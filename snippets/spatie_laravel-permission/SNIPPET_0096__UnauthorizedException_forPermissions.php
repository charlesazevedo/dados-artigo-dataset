<?php
/**
 * spatie_laravel-permission:SNIPPET_0096
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Exceptions/UnauthorizedException.php
 * Linhas ......: 29-41
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function forPermissions(array $permissions): static
{
    $message = __('User does not have the right permissions.');
    if (Config::displayPermissionInException()) {
        $message .= ' ' . __('Necessary permissions are :permissions', ['permissions' => implode(', ', $permissions)]);
    }
    $exception = new static(403, $message, null, []);
    $exception->requiredPermissions = $permissions;
    return $exception;
}
