<?php
/**
 * filp_whoops:SNIPPET_0090
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/XmlResponseHandler.php
 * Linhas ......: 28-36
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  bool|null  $returnFrames
 * @return bool|static
 */
public function addTraceToOutput($returnFrames = null)
{
    if (func_num_args() == 0) {
        return $this->returnFrames;
    }
    $this->returnFrames = (bool) $returnFrames;
    return $this;
}
