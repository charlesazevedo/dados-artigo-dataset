<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0156
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 265-283
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function filterTagBlock(string $tags): ?string
{
    $tags = trim($tags);
    if (!$tags) {
        return null;
    }
    if ($tags[0] !== '@') {
        // @codeCoverageIgnoreStart
        // Can't simulate this; this only happens if there is an error with the parsing of the DocBlock that
        // we didn't foresee.
        throw new LogicException('A tag block started with text instead of an at-sign(@): ' . $tags);
        // @codeCoverageIgnoreEnd
    }
    return $tags;
}
