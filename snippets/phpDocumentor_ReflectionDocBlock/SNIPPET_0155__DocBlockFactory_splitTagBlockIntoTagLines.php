<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0155
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlockFactory.php
 * Linhas ......: 251-263
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return string[]
 */
private function splitTagBlockIntoTagLines(string $tags): array
{
    $result = [];
    foreach (explode("\n", $tags) as $tagLine) {
        if ($tagLine !== '' && strpos($tagLine, '@') === 0) {
            $result[] = $tagLine;
        } else {
            $result[count($result) - 1] .= "\n" . $tagLine;
        }
    }
    return $result;
}
