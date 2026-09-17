<?php
/**
 * filp_whoops:SNIPPET_0100
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 434-442
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set whether to handle unconditionally.
 *
 * Allows to disable all attempts to dynamically decide whether to handle
 * or return prematurely. Set this to ensure that the handler will perform,
 * no matter what.
 *
 * @param bool|null $value
 *
 * @return bool|static
 */
public function handleUnconditionally($value = null)
{
    if (func_num_args() == 0) {
        return $this->handleUnconditionally;
    }
    $this->handleUnconditionally = (bool) $value;
    return $this;
}
