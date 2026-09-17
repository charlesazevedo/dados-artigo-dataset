<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0078
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Example.php
 * Linhas ......: 88-130
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Null Safety, Unnecessary Else, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function create(string $body): ?Tag
{
    // File component: File path in quotes or File URI / Source information
    if (!preg_match('/^\s*(?:(\"[^\"]+\")|(\S+))(?:\s+(.*))?$/sux', $body, $matches)) {
        return null;
    }
    $filePath = null;
    $fileUri = null;
    if (array_key_exists(1, $matches) && $matches[1] !== '') {
        $filePath = $matches[1];
    } else {
        $fileUri = array_key_exists(2, $matches) ? $matches[2] : '';
    }
    $startingLine = 1;
    $lineCount = 0;
    $description = null;
    if (array_key_exists(3, $matches)) {
        $description = $matches[3];
        // Starting line / Number of lines / Description
        if (preg_match('/^([1-9]\d*)(?:\s+((?1))\s*)?(.*)$/sux', $matches[3], $contentMatches)) {
            $startingLine = (int) $contentMatches[1];
            if (isset($contentMatches[2])) {
                $lineCount = (int) $contentMatches[2];
            }
            if (array_key_exists(3, $contentMatches)) {
                $description = $contentMatches[3];
            }
        }
    }
    return new static($filePath ?? $fileUri ?? '', $fileUri !== null, $startingLine, $lineCount, $description);
}
