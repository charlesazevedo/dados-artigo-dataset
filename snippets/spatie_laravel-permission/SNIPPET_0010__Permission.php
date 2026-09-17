<?php
/**
 * spatie_laravel-permission:SNIPPET_0010
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestModels/Permission.php
 * Linhas ......: 8-38
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Permission extends \Spatie\Permission\Models\Permission
{
    use SoftDeletes;
    protected $primaryKey = 'permission_test_id';
    protected $visible = ['permission_test_id', 'name'];
    protected static function boot()
    {
        parent::boot();
        static::creating(static function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = Str::uuid()->toString();
            }
        });
    }
    public function getIncrementing(): bool
    {
        return false;
    }
    public function getKeyType(): string
    {
        return 'string';
    }
}
