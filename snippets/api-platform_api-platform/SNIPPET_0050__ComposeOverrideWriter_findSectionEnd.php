<?php
/**
 * api-platform_api-platform:SNIPPET_0050
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ComposeOverrideWriter.php
 * Linhas ......: 131-146
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Walk forward from `$from` and stop at the first line whose indent is
 * shallower than `$parentIndent + 1`. Blank lines stay inside the section.
 *
 * @param list<string> $lines
 */
private function findSectionEnd(array $lines, int $from, int $parentIndent): int
{
    $total = count($lines);
    for ($i = $from; $i < $total; ++$i) {
        $line = $lines[$i];
        if ('' === trim($line)) {
            continue;
        }
        $leading = strspn($line, ' ');
        if ($leading <= $parentIndent) {
            return $i;
        }
    }
    return $total;
}
