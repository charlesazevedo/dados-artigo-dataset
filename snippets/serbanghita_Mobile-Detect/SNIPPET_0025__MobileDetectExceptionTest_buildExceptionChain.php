<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0025
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 296-307
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Build an array representing the full exception chain.
 *
 * @return \Throwable[]
 */
private function buildExceptionChain(\Throwable $exception): array
{
    $chain = [];
    $current = $exception;
    while ($current !== null) {
        $chain[] = $current;
        $current = $current->getPrevious();
    }
    return $chain;
}
