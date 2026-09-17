<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0154
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 232-246
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates the tag objects.
 *
 * @param string $tags Tag block to parse.
 * @param Types\Context $context Context of the parsed Tag
 *
 * @return DocBlock\Tag[]
 */
private function parseTagBlock(string $tags, Types\Context $context): array
{
    $tags = $this->filterTagBlock($tags);
    if ($tags === null) {
        return [];
    }
    $result = [];
    $lines = $this->splitTagBlockIntoTagLines($tags);
    foreach ($lines as $key => $tagLine) {
        $result[$key] = $this->tagFactory->create(trim($tagLine), $context);
    }
    return $result;
}
