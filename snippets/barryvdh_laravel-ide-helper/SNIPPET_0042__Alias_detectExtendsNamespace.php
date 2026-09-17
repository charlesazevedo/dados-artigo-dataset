<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0042
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 292-299
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Detect the extends namespace
 */
protected function detectExtendsNamespace()
{
    if (strpos($this->extends, '\\') !== false) {
        $nsParts = explode('\\', $this->extends);
        $this->extendsClass = array_pop($nsParts);
        $this->extendsNamespace = implode('\\', $nsParts);
    }
}
