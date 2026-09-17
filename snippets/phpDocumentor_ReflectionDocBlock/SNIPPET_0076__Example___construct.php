<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0076
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Example.php
 * Linhas ......: 46-65
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __construct(string $filePath, bool $isURI, int $startingLine, int $lineCount, ?string $content)
{
    Assert::stringNotEmpty($filePath);
    Assert::greaterThanEq($startingLine, 1);
    Assert::greaterThanEq($lineCount, 0);
    $this->filePath = $filePath;
    $this->startingLine = $startingLine;
    $this->lineCount = $lineCount;
    if ($content !== null) {
        $this->content = trim($content);
    }
    $this->isURI = $isURI;
}
