<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0022
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/ExampleFinder.php
 * Linhas ......: 42-52
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempts to find the example contents for the given descriptor.
 */
public function find(Example $example): string
{
    $filename = $example->getFilePath();
    $file = $this->getExampleFileContents($filename);
    if ($file === null) {
        return sprintf('** File not found : %s **', $filename);
    }
    return implode('', array_slice($file, $example->getStartingLine() - 1, $example->getLineCount()));
}
