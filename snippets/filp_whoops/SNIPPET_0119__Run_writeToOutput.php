<?php
/**
 * filp_whoops:SNIPPET_0119
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 362-369
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Should Whoops push output directly to the client?
 * If this is false, output will be returned by handleException.
 *
 * @param bool|int $send
 *
 * @return bool
 */
public function writeToOutput($send = null)
{
    if (func_num_args() == 0) {
        return $this->sendOutput;
    }
    return $this->sendOutput = (bool) $send;
}
