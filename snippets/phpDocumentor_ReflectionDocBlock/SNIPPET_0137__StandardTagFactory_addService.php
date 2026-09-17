<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0137
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 195-198
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function addService(object $service, ?string $alias = null): void
{
    $this->serviceLocator[$alias ?? get_class($service)] = $service;
}
