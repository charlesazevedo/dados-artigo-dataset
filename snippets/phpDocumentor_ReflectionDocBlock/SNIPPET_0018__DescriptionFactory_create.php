<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0018
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/DescriptionFactory.php
 * Linhas ......: 64-85
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the parsed text of this description.
 */
public function create(string $contents, ?TypeContext $context = null): Description
{
    $tokens = $this->lex($contents);
    $count = count($tokens);
    $tagCount = 0;
    $tags = [];
    for ($i = 1; $i < $count; $i += 2) {
        $tags[] = $this->tagFactory->create($tokens[$i], $context);
        $tokens[$i] = '%' . ++$tagCount . '$s';
    }
    //In order to allow "literal" inline tags, the otherwise invalid
    //sequence "{@}" is changed to "@", and "{}" is changed to "}".
    //"%" is escaped to "%%" because of vsprintf.
    //See unit tests for examples.
    for ($i = 0; $i < $count; $i += 2) {
        $tokens[$i] = str_replace(['{@}', '{}', '%'], ['@', '}', '%%'], $tokens[$i]);
    }
    return new Description(implode('', $tokens), $tags);
}
