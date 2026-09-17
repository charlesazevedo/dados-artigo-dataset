<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0066
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 960-969
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the related model uses the SoftDeletes trait
 *
 * @param Relation $relationObj
 *
 * @return bool
 */
protected function relatedModelUsesSoftDeletes(Relation $relationObj): bool
{
    if (!$this->laravel['config']->get('ide-helper.soft_deletes_force_nullable', true)) {
        return false;
    }
    $relatedModel = $relationObj->getRelated();
    return in_array('Illuminate\Database\Eloquent\SoftDeletes', class_uses_recursive($relatedModel));
}
