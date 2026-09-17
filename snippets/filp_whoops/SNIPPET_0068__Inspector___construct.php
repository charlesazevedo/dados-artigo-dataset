<?php
/**
 * filp_whoops:SNIPPET_0068
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 44-48
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param \Throwable $exception The exception to inspect
 * @param \Whoops\Inspector\InspectorFactoryInterface $factory
 */
public function __construct($exception, $factory = null)
{
    $this->exception = $exception;
    $this->inspectorFactory = $factory ?: new InspectorFactory();
}
