<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0077
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1410-1421
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get method comment based on it DocBlock comment
 *
 * @param \ReflectionMethod $reflection
 *
 * @return null|string
 */
protected function getCommentFromDocBlock(\ReflectionMethod $reflection)
{
    $context = $this->getDocBlockContext($reflection);
    $comment = '';
    $phpdoc = new DocBlock($reflection, $context);
    if ($phpdoc->hasTag('comment')) {
        $comment = $phpdoc->getTagsByName('comment')[0]->getContent();
    }
    return $comment;
}
