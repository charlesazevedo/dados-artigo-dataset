<?php
/**
 * filp_whoops:SNIPPET_0084
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 208-216
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Only output to logger.
 * @param  bool|null $loggerOnly
 * @return static|bool
 */
public function loggerOnly($loggerOnly = null)
{
    if (func_num_args() == 0) {
        return $this->loggerOnly;
    }
    $this->loggerOnly = (bool) $loggerOnly;
    return $this;
}
