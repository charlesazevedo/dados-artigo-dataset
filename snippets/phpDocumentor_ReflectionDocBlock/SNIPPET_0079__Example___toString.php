<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0079
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Example.php
 * Linhas ......: 146-164
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Complex Method, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns a string representation for this tag.
 */
public function __toString(): string
{
    $filePath = $this->filePath;
    $isDefaultLine = $this->startingLine === 1 && $this->lineCount === 0;
    $startingLine = !$isDefaultLine ? (string) $this->startingLine : '';
    $lineCount = !$isDefaultLine ? (string) $this->lineCount : '';
    $content = (string) $this->content;
    return $filePath . ($startingLine !== '' ? ($filePath !== '' ? ' ' : '') . $startingLine : '') . ($lineCount !== '' ? ($filePath !== '' || $startingLine !== '' ? ' ' : '') . $lineCount : '') . ($content !== '' ? ($filePath !== '' || $startingLine !== '' || $lineCount !== '' ? ' ' : '') . $content : '');
}
