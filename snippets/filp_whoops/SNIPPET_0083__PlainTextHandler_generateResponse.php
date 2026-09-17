<?php
/**
 * filp_whoops:SNIPPET_0083
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 175-190
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create plain text response and return it as a string
 * @return string
 */
public function generateResponse()
{
    $exception = $this->getException();
    $message = $this->getExceptionOutput($exception);
    if ($this->addPreviousToOutput) {
        $previous = $exception->getPrevious();
        while ($previous) {
            $message .= "\n\nCaused by\n" . $this->getExceptionOutput($previous);
            $previous = $previous->getPrevious();
        }
    }
    return $message . $this->getTraceOutput() . "\n";
}
