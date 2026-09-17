<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0007
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/unit/DocBlock/Tags/Factory/TagFactoryTestCase.php
 * Linhas ......: 34-47
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function parseTag(string $tag): PhpDocTagNode
{
    $config = new ParserConfig(['indexes' => true, 'lines' => true]);
    $lexer = new Lexer($config);
    $constParser = new ConstExprParser($config);
    $phpDocParser = new PhpDocParser($config, new TypeParser($config, $constParser), $constParser);
    $tagNode = $phpDocParser->parseTag(new TokenIterator($lexer->tokenize($tag)));
    if (property_exists($tagNode->value, 'description') === true) {
        $tagNode->value->setAttribute('description', $tagNode->value->description);
    }
    return $tagNode;
}
