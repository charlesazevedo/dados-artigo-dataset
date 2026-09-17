<?php
/**
 * spatie_laravel-permission:SNIPPET_0015
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/ContentPolicy.php
 * Linhas ......: 7-23
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class ContentPolicy
{
    public function before(Authorizable $user, string $ability): ?bool
    {
        return $user->hasRole('testAdminRole', 'admin') ?: null;
    }
    public function view($user, $content)
    {
        return $user->id === $content->user_id;
    }
    public function update($user, $modelRecord): bool
    {
        return $user->id === $modelRecord->user_id || $user->can('edit-articles');
    }
}
