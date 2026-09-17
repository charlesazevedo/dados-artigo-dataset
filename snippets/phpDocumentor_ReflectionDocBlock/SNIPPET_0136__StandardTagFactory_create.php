<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0136
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 176-185
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function create(string $tagLine, ?TypeContext $context = null): Tag
{
    if (!$context) {
        $context = new TypeContext('');
    }
    [$tagName, $tagBody] = $this->extractTagParts($tagLine);
    return $this->createTag(trim($tagBody), $tagName, $context);
}
