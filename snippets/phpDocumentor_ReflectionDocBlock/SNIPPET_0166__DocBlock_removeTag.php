<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0166
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock.php
 * Linhas ......: 209-217
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Remove a tag from this DocBlock.
 *
 * @param Tag $tagToRemove The tag to remove.
 */
public function removeTag(Tag $tagToRemove): void
{
    foreach ($this->tags as $key => $tag) {
        if ($tag === $tagToRemove) {
            unset($this->tags[$key]);
            break;
        }
    }
}
