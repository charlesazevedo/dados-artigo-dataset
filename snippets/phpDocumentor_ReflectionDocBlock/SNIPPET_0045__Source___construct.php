<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0045
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Source.php
 * Linhas ......: 40-48
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param int|string      $startingLine should be a to int convertible value
 * @param int|string|null $lineCount    should be a to int convertible value
 */
public function __construct($startingLine, $lineCount = null, ?Description $description = null)
{
    Assert::integerish($startingLine);
    Assert::nullOrIntegerish($lineCount);
    $this->startingLine = (int) $startingLine;
    $this->lineCount = $lineCount !== null ? (int) $lineCount : null;
    $this->description = $description;
}
