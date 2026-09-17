<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0041
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 278-287
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Detect the namespace
 */
protected function detectNamespace()
{
    if (strpos($this->alias, '\\')) {
        $nsParts = explode('\\', $this->alias);
        $this->short = array_pop($nsParts);
        $this->namespace = implode('\\', $nsParts);
    } else {
        $this->short = $this->alias;
    }
}
