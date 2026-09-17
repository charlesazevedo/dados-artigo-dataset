<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0013
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/integration/ModifyBackTraceSafeTest.php
 * Linhas ......: 41-53
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function traverseArray(array $nodes): array
{
    $doNodes = [];
    foreach ($nodes as &$node) {
        $node = $this->callback($node);
        $node = $this->traverseNode($node);
        $doNodes[] = $node;
    }
    return $doNodes;
}
