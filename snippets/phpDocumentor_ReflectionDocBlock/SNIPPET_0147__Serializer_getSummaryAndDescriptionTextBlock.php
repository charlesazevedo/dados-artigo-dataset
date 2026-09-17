<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0147
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Serializer.php
 * Linhas ......: 124-135
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function getSummaryAndDescriptionTextBlock(DocBlock $docblock, ?int $wrapLength): string
{
    $text = $docblock->getSummary() . ((string) $docblock->getDescription() ? "\n\n" . $docblock->getDescription() : '');
    if ($wrapLength !== null) {
        $text = wordwrap($text, $wrapLength);
        return $text;
    }
    return $text;
}
