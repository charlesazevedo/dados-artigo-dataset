<?php
/**
 * spatie_laravel-permission:SNIPPET_0104
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 114-126
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Register the permission check method on the gate.
 * We resolve the Gate fresh here, for benefit of long-running instances.
 */
public function registerPermissions(Gate $gate): bool
{
    $gate->before(function (Authorizable $user, string $ability, array &$args = []) {
        if (is_string($args[0] ?? null) && !class_exists($args[0])) {
            $guard = array_shift($args);
        }
        if (method_exists($user, 'checkPermissionTo')) {
            return $user->checkPermissionTo($ability, $guard ?? null) ?: null;
        }
    });
    return true;
}
