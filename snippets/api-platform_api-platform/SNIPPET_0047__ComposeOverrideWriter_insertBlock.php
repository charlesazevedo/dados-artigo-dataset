<?php
/**
 * api-platform_api-platform:SNIPPET_0047
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ComposeOverrideWriter.php
 * Linhas ......: 59-74
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function insertBlock(string $contents, string $file): string
{
    $lines = preg_split('/\R/', $contents) ?: [];
    $sectionEnd = $this->findEnvironmentSectionEnd($lines);
    if (null === $sectionEnd) {
        throw new RuntimeException(sprintf('Could not find services.{%s}.environment in %s; cannot inject the Hydra+Mercure Link header.', implode('|', self::PHP_SERVICE_CANDIDATES), $file));
    }
    array_splice($lines, $sectionEnd, 0, explode("\n", self::renderBlock('      ')));
    return implode("\n", $lines);
}
