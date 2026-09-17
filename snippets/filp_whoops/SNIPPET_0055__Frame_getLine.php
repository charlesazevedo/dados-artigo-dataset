<?php
/**
 * filp_whoops:SNIPPET_0055
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 75-78
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return int|null
 */
public function getLine()
{
    return isset($this->frame['line']) ? $this->frame['line'] : null;
}
