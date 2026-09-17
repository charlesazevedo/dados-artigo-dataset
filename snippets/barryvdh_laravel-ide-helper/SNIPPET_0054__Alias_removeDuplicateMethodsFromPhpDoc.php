<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0054
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 595-607
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Removes method tags from the doc comment that already appear as functions inside the class.
 * This prevents duplicate function errors in the IDE.
 *
 * @return void
 */
protected function removeDuplicateMethodsFromPhpDoc()
{
    $methodNames = [];
    foreach ($this->getMethods() as $method) {
        $methodNames[$method->getName()] = true;
    }
    foreach ($this->phpdoc->getTags() as $tag) {
        if ($tag instanceof MethodTag && isset($methodNames[$tag->getMethodName()])) {
            $this->phpdoc->deleteTag($tag);
        }
    }
}
