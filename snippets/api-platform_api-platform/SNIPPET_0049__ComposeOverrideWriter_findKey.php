<?php
/**
 * api-platform_api-platform:SNIPPET_0049
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ComposeOverrideWriter.php
 * Linhas ......: 113-123
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Locate a key declared at exactly `$indent` between `$from` and `$to`.
 *
 * @param list<string> $lines
 */
private function findKey(array $lines, int $from, int $to, string $indent, string $key): ?int
{
    $pattern = '/^' . preg_quote($indent, '/') . preg_quote($key, '/') . ':\s*$/';
    for ($i = $from; $i < $to; ++$i) {
        if (preg_match($pattern, $lines[$i])) {
            return $i;
        }
    }
    return null;
}
