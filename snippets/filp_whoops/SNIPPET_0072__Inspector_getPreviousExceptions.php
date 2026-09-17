<?php
/**
 * filp_whoops:SNIPPET_0072
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 161-174
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns an array of all previous exceptions for this inspector's exception
 * @return \Throwable[]
 */
public function getPreviousExceptions()
{
    if ($this->previousExceptions === null) {
        $this->previousExceptions = [];
        $prev = $this->exception->getPrevious();
        while ($prev !== null) {
            $this->previousExceptions[] = $prev;
            $prev = $prev->getPrevious();
        }
    }
    return $this->previousExceptions;
}
