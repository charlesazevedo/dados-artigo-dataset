<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0026
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 279-308
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Normalize the return tag (make full namespace, replace interfaces, resolve $this)
 *
 * @param DocBlock $phpdoc
 */
protected function normalizeReturn(DocBlock $phpdoc)
{
    //Get the return type and adjust them for better autocomplete
    $tag = $this->getReturnTag($phpdoc);
    if ($tag === null) {
        $this->return = null;
        return;
    }
    // Get the expanded type
    $returnValue = $tag->getType();
    if (array_key_exists($returnValue, $this->returnTypeNormalizers)) {
        $returnValue = $this->returnTypeNormalizers[$returnValue];
    }
    if ($returnValue === '$this') {
        $returnValue = $this->root;
    }
    // Replace the interfaces
    foreach ($this->interfaces as $interface => $real) {
        $returnValue = str_replace($interface, $real, $returnValue);
    }
    // Set the changed content
    $tag->setContent($returnValue . ' ' . $tag->getDescription());
    $this->return = $returnValue;
}
