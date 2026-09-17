<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0082
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1516-1543
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling, Dead Code, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generate factory method from "HasFactory" trait.
 *
 * @param Model $model
 */
protected function getFactoryMethods($model)
{
    if (!class_exists(Factory::class)) {
        return;
    }
    $modelName = get_class($model);
    $traits = class_uses_recursive($modelName);
    if (!in_array('Illuminate\Database\Eloquent\Factories\HasFactory', $traits)) {
        return;
    }
    if ($modelName::newFactory()) {
        $factory = get_class($modelName::newFactory());
    } else {
        $factory = Factory::resolveFactoryName($modelName);
    }
    $factory = '\\' . trim($factory, '\\');
    if (!class_exists($factory)) {
        return;
    }
    $this->setMethod('factory', $factory, ['$count = null, $state = []']);
}
