<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0025
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 256-272
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Normalize the parameters
 *
 * @param DocBlock $phpdoc
 */
protected function normalizeParams(DocBlock $phpdoc)
{
    //Get the return type and adjust them for beter autocomplete
    $paramTags = $phpdoc->getTagsByName('param');
    if ($paramTags) {
        /** @var ParamTag $tag */
        foreach ($paramTags as $tag) {
            // Convert the keywords
            $content = $this->convertKeywords($tag->getContent());
            $tag->setContent($content);
            // Get the expanded type and re-set the content
            $content = $tag->getType() . ' ' . $tag->getVariableName() . ' ' . $tag->getDescription();
            $tag->setContent(trim($content));
        }
    }
}
