<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0093
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Generic.php
 * Linhas ......: 80-88
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Validates if the tag name matches the expected format, otherwise throws an exception.
 */
private function validateTagName(string $name): void
{
    if (!preg_match('/^' . StandardTagFactory::REGEX_TAGNAME . '$/u', $name)) {
        throw new InvalidArgumentException('The tag name "' . $name . '" is not wellformed. Tags may only consist of letters, underscores, ' . 'hyphens and backslashes.');
    }
}
