<?php
/**
 * api-platform_api-platform:SNIPPET_0041
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 156-168
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private static function composerHasRequirement(string $apiDir, string $package): bool
{
    $manifest = $apiDir . '/composer.json';
    if (!is_file($manifest)) {
        return false;
    }
    $json = json_decode((string) file_get_contents($manifest), true);
    if (!\is_array($json)) {
        return false;
    }
    return isset($json['require'][$package]) || isset($json['require-dev'][$package]);
}
