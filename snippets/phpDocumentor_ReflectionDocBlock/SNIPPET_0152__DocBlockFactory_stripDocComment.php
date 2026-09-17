<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0152
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 122-134
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Strips the asterisks from the DocBlock comment.
 *
 * @param string $comment String containing the comment text.
 */
private function stripDocComment(string $comment): string
{
    $comment = preg_replace('#[ \t]*(?:\/\*\*|\*\/|\*)?[ \t]?(.*)?#u', '$1', $comment);
    Assert::string($comment);
    $comment = trim($comment);
    // reg ex above is not able to remove */ from a single line docblock
    if (substr($comment, -2) === '*/') {
        $comment = trim(substr($comment, 0, -2));
    }
    return str_replace(["\r\n", "\r"], "\n", $comment);
}
