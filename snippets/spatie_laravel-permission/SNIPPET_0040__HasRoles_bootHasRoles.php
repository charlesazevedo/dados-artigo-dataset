<?php
/**
 * spatie_laravel-permission:SNIPPET_0040
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 27-42
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function bootHasRoles(): void
{
    static::deleting(function ($model) {
        if (method_exists($model, 'isForceDeleting') && !$model->isForceDeleting()) {
            return;
        }
        $teams = app(PermissionRegistrar::class)->teams;
        app(PermissionRegistrar::class)->teams = false;
        $model->roles()->detach();
        if ($model instanceof Permission) {
            $model->users()->detach();
        }
        app(PermissionRegistrar::class)->teams = $teams;
    });
}
