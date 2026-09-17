<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0096
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/PropertyFactory.php
 * Linhas ......: 50-53
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function supports(PhpDocTagNode $node, Context $context): bool
{
    return $node->value instanceof PropertyTagValueNode && $node->name === '@property';
}
