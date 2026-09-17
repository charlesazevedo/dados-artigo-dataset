<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0081
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1499-1509
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generates methods provided by the SoftDeletes trait
 * @param Model $model
 */
protected function getSoftDeleteMethods($model)
{
    $traits = class_uses_recursive($model);
    if (in_array('Illuminate\Database\Eloquent\SoftDeletes', $traits)) {
        $modelName = $this->getClassNameInDestinationFile($model, get_class($model));
        $builder = $this->getClassNameInDestinationFile($model, \Illuminate\Database\Eloquent\Builder::class);
        $this->setMethod('withTrashed', $builder . '<static>|' . $modelName, ['bool $withTrashed = true']);
        $this->setMethod('withoutTrashed', $builder . '<static>|' . $modelName, []);
        $this->setMethod('onlyTrashed', $builder . '<static>|' . $modelName, []);
    }
}
