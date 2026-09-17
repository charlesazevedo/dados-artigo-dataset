<?php
/**
 * filp_whoops:SNIPPET_0123
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 540-551
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function addFrameFilter($filterCallback)
{
    if (!is_callable($filterCallback)) {
        throw new \InvalidArgumentException(sprintf("A frame filter must be of type callable, %s type given.", gettype($filterCallback)));
    }
    $this->frameFilters[] = $filterCallback;
    return $this;
}
