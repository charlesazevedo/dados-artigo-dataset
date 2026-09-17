<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0084
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Author.php
 * Linhas ......: 90-101
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempts to create a new Author object based on the tag body.
 */
public static function create(string $body): ?self
{
    $splitTagContent = preg_match('/^([^\<]*)(?:\<([^\>]*)\>)?$/u', $body, $matches);
    if (!$splitTagContent) {
        return null;
    }
    $authorName = trim($matches[1]);
    $email = isset($matches[2]) ? trim($matches[2]) : '';
    return new static($authorName, $email);
}
