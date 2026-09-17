<?php
/**
 * filp_whoops:SNIPPET_0125
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 595-606
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Echo something to the browser.
 *
 * @param string $output
 *
 * @return Run
 */
private function writeToOutputNow($output)
{
    if ($this->sendHttpCode() && Misc::canSendHeaders()) {
        $this->system->setHttpResponseCode($this->sendHttpCode());
    }
    echo $output;
    return $this;
}
