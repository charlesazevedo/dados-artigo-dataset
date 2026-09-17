<?php
/**
 * spatie_laravel-permission:SNIPPET_0077
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasPermissions.php
 * Linhas ......: 517-522
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  Permission|Role  $roleOrPermission
 *
 * @throws GuardDoesNotMatch
 */
protected function ensureModelSharesGuard($roleOrPermission): void
{
    if (!$this->getGuardNames()->contains($roleOrPermission->guard_name)) {
        throw GuardDoesNotMatch::create($roleOrPermission->guard_name, $this->getGuardNames());
    }
}
