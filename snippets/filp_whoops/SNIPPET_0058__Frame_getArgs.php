<?php
/**
 * filp_whoops:SNIPPET_0058
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 99-102
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return array
 */
public function getArgs()
{
    return isset($this->frame['args']) ? (array) $this->frame['args'] : [];
}
