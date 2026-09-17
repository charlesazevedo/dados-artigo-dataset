<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0014
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/integration/ModifyBackTraceSafeTest.php
 * Linhas ......: 70-77
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function traverseNode(Node $node): Node
{
    if ($node->children) {
        $this->traverseArray($node->children);
    }
    return $node;
}
