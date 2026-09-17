<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0027
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/InvalidTag.php
 * Linhas ......: 137-144
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function render(?Formatter $formatter = null): string
{
    if ($formatter === null) {
        $formatter = new Formatter\PassthroughFormatter();
    }
    return $formatter->format($this);
}
