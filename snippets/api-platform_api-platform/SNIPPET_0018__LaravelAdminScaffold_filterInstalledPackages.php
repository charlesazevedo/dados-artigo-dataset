<?php
/**
 * api-platform_api-platform:SNIPPET_0018
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 89-105
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string> $packages
 *
 * @return array<string>
 */
public static function filterInstalledPackages(string $projectDir, array $packages): array
{
    $manifest = $projectDir . '/package.json';
    if (!is_file($manifest)) {
        return $packages;
    }
    $json = json_decode((string) file_get_contents($manifest), true);
    if (!\is_array($json)) {
        return $packages;
    }
    $installed = array_merge(\is_array($json['dependencies'] ?? null) ? array_keys($json['dependencies']) : [], \is_array($json['devDependencies'] ?? null) ? array_keys($json['devDependencies']) : []);
    return array_values(array_diff($packages, $installed));
}
