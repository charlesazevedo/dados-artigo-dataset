<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0060
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Formatter/AlignFormatter.php
 * Linhas ......: 31-36
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param Tag[] $tags All tags that should later be aligned with the formatter.
 */
public function __construct(array $tags)
{
    foreach ($tags as $tag) {
        $this->maxLen = max($this->maxLen, strlen($tag->getName()));
    }
}
