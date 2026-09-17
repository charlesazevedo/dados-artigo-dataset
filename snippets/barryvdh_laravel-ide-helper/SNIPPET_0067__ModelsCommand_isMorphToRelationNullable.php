<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0067
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 978-995
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the morphTo relation is nullable
 *
 * @param Relation $relationObj
 *
 * @return bool
 */
protected function isMorphToRelationNullable(Relation $relationObj): bool
{
    $reflectionObj = new ReflectionObject($relationObj);
    if (!$reflectionObj->hasProperty('foreignKey')) {
        return false;
    }
    $fkProp = $reflectionObj->getProperty('foreignKey');
    foreach (Arr::wrap($fkProp->getValue($relationObj)) as $foreignKey) {
        if (isset($this->nullableColumns[$foreignKey])) {
            return true;
        }
    }
    return false;
}
