<?php
/**
 * filp_whoops:SNIPPET_0077
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/CallbackHandler.php
 * Linhas ......: 27-36
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @throws InvalidArgumentException If argument is not callable
 * @param  callable                 $callable
 */
public function __construct($callable)
{
    if (!is_callable($callable)) {
        throw new InvalidArgumentException('Argument to ' . __METHOD__ . ' must be valid callable');
    }
    $this->callable = $callable;
}
