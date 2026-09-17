<?php
/**
 * filp_whoops:SNIPPET_0116
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 250-257
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Should Whoops allow Handlers to force the script to quit?
 *
 * @param bool|int $exit
 *
 * @return bool
 */
public function allowQuit($exit = null)
{
    if (func_num_args() == 0) {
        return $this->allowQuit;
    }
    return $this->allowQuit = (bool) $exit;
}
