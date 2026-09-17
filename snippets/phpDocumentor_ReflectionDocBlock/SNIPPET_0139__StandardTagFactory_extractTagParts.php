<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0139
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 227-237
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Extracts all components for a tag.
 *
 * @return string[]
 */
private function extractTagParts(string $tagLine): array
{
    $matches = [];
    if (!preg_match('/^@(' . self::REGEX_TAGNAME . ')((?:[\s\(\{])\s*([^\s].*)|$)/us', $tagLine, $matches)) {
        throw new InvalidArgumentException('The tag "' . $tagLine . '" does not seem to be wellformed, please check it for errors');
    }
    return array_slice($matches, 1);
}
