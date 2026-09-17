<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0165
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock.php
 * Linhas ......: 193-202
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if a tag of a certain type is present in this DocBlock.
 *
 * @param string $name Tag name to check for.
 */
public function hasTag(string $name): bool
{
    foreach ($this->getTags() as $tag) {
        if ($tag->getName() === $name) {
            return true;
        }
    }
    return false;
}
