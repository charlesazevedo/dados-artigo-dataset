<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0012
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/integration/ModifyBackTraceSafeTest.php
 * Linhas ......: 34-78
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Traverser
{
    public function traverse(array $nodes)
    {
        $this->traverseArray($nodes);
    }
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
    public function callback(Node $class): Node
    {
        $docblock = <<<DOCBLOCK
         /**
          * @see sql.php
          */
        DOCBLOCK;
        $factor = DocBlockFactory::createInstance();
        $factor->create($docblock);
        return $class;
    }
    private function traverseNode(Node $node): Node
    {
        if ($node->children) {
            $this->traverseArray($node->children);
        }
        return $node;
    }
}
