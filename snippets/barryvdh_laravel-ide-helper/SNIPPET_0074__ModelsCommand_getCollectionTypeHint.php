<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0074
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1308-1316
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine a model classes' collection type hint.
 *
 * @param string $collectionClassNameInModel
 * @param string $relatedModel
 * @return string
 */
protected function getCollectionTypeHint(string $collectionClassNameInModel, string $relatedModel): string
{
    $useGenericsSyntax = $this->laravel['config']->get('ide-helper.use_generics_annotations', true);
    if ($useGenericsSyntax) {
        return $collectionClassNameInModel . '<int, ' . $relatedModel . '>';
    } else {
        return $collectionClassNameInModel . '|' . $relatedModel . '[]';
    }
}
