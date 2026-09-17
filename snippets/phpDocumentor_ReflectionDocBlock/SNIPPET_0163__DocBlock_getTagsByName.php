<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0163
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock.php
 * Linhas ......: 150-163
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns an array of tags matching the given name. If no tags are found
 * an empty array is returned.
 *
 * @param string $name String to search by.
 *
 * @return Tag[]
 */
public function getTagsByName(string $name): array
{
    $result = [];
    foreach ($this->getTags() as $tag) {
        if ($tag->getName() !== $name) {
            continue;
        }
        $result[] = $tag;
    }
    return $result;
}
