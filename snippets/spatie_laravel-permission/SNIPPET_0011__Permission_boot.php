<?php
/**
 * spatie_laravel-permission:SNIPPET_0011
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestModels/Permission.php
 * Linhas ......: 19-27
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected static function boot()
{
    parent::boot();
    static::creating(static function ($model) {
        if (empty($model->{$model->getKeyName()})) {
            $model->{$model->getKeyName()} = Str::uuid()->toString();
        }
    });
}
