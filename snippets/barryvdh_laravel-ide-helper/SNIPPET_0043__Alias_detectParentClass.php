<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0043
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 304-311
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Detect the parent class
 */
protected function detectParentClass()
{
    $reflection = new ReflectionClass($this->root);
    $parentClass = $reflection->getParentClass();
    $this->parentClass = $parentClass ? '\\' . $parentClass->getName() : null;
}
