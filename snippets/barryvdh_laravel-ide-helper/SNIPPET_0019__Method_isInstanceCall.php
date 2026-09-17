<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0019
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 128-131
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return bool
 */
public function isInstanceCall()
{
    return !($this->method->isClosure() || $this->method->isStatic());
}
