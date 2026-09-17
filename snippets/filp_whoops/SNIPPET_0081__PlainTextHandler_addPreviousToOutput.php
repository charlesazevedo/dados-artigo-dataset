<?php
/**
 * filp_whoops:SNIPPET_0081
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 128-136
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add previous exceptions to output.
 * @param  bool|null $addPreviousToOutput
 * @return bool|static
 */
public function addPreviousToOutput($addPreviousToOutput = null)
{
    if (func_num_args() == 0) {
        return $this->addPreviousToOutput;
    }
    $this->addPreviousToOutput = (bool) $addPreviousToOutput;
    return $this;
}
