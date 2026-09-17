<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0022
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 192-205
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param DocBlock|null $phpdoc
 * @return ReturnTag|null
 */
public function getReturnTag($phpdoc = null)
{
    if ($phpdoc === null) {
        $phpdoc = $this->phpdoc;
    }
    $returnTags = $phpdoc->getTagsByName('return');
    if (count($returnTags) === 0) {
        return null;
    }
    return reset($returnTags);
}
