<?php
/**
 * filp_whoops:SNIPPET_0115
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 231-241
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Unregisters all handlers registered by this Whoops\Run instance.
 *
 * @return Run
 */
public function unregister()
{
    if ($this->isRegistered) {
        $this->system->restoreExceptionHandler();
        $this->system->restoreErrorHandler();
        $this->isRegistered = false;
    }
    return $this;
}
