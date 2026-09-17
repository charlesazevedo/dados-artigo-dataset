<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0148
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Serializer.php
 * Linhas ......: 137-155
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function addTagBlock(DocBlock $docblock, ?int $wrapLength, string $indent, string $comment): string
{
    foreach ($docblock->getTags() as $tag) {
        $tagText = $this->tagFormatter->format($tag);
        if ($wrapLength !== null) {
            $tagText = wordwrap($tagText, $wrapLength);
        }
        $tagText = str_replace("\n", sprintf("\n%s * ", $indent), $tagText);
        $comment .= sprintf("%s * %s\n", $indent, $tagText);
    }
    return $comment;
}
