<?php
/**
 * filp_whoops:SNIPPET_0079
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 74-86
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the output logger interface.
 * @throws InvalidArgumentException     If argument is not null or a LoggerInterface
 * @param  \Psr\Log\LoggerInterface|null $logger
 */
public function setLogger($logger = null)
{
    if (!(is_null($logger) || $logger instanceof LoggerInterface)) {
        throw new InvalidArgumentException('Argument to ' . __METHOD__ . " must be a valid Logger Interface (aka. Monolog), " . get_class($logger) . ' given.');
    }
    $this->logger = $logger;
}
