<?php
/**
 * filp_whoops:SNIPPET_0070
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 133-136
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Does the wrapped Exception has a previous Exception?
 * @return bool
 */
public function hasPreviousException()
{
    return $this->previousExceptionInspector || $this->exception->getPrevious();
}
