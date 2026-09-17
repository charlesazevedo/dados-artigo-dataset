<?php
/**
 * filp_whoops:SNIPPET_0097
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 331-342
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the code of the exception currently being handled.
 *
 * @return string
 */
protected function getExceptionCode()
{
    $exception = $this->getException();
    $code = $exception->getCode();
    if ($exception instanceof \ErrorException) {
        // ErrorExceptions wrap the php-error types within the 'severity' property
        $code = Misc::translateErrorCode($exception->getSeverity());
    }
    return (string) $code;
}
