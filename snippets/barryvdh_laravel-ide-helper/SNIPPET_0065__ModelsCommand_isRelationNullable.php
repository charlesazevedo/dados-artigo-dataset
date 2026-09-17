<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0065
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 918-951
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Other, Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the relation is nullable
 *
 * @param string   $relation
 * @param Relation $relationObj
 *
 * @return bool
 */
protected function isRelationNullable(string $relation, Relation $relationObj): bool
{
    $reflectionObj = new ReflectionObject($relationObj);
    if (in_array($relation, ['hasOne', 'hasOneThrough', 'morphOne'], true)) {
        $defaultProp = $reflectionObj->getProperty('withDefault');
        return !$defaultProp->getValue($relationObj);
    }
    if (!$reflectionObj->hasProperty('foreignKey')) {
        return false;
    }
    $fkProp = $reflectionObj->getProperty('foreignKey');
    $enforceNullableRelation = $this->laravel['config']->get('ide-helper.enforce_nullable_relationships', true);
    foreach (Arr::wrap($fkProp->getValue($relationObj)) as $foreignKey) {
        if (isset($this->nullableColumns[$foreignKey])) {
            return true;
        }
        if (!in_array($foreignKey, $this->foreignKeyConstraintsColumns, true)) {
            return $enforceNullableRelation;
        }
    }
    if ($this->relatedModelUsesSoftDeletes($relationObj)) {
        return true;
    }
    return false;
}
