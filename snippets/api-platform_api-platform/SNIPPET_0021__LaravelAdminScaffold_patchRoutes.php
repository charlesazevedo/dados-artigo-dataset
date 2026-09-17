<?php
/**
 * api-platform_api-platform:SNIPPET_0021
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 141-152
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function patchRoutes(string $projectDir): void
{
    $routesFile = $projectDir . '/routes/web.php';
    if (!is_file($routesFile)) {
        throw new RuntimeException(sprintf('Could not find %s.', $routesFile));
    }
    $existing = (string) file_get_contents($routesFile);
    $patched = self::appendAdminRoute($existing);
    if ($patched !== $existing) {
        FileWriter::write($routesFile, $patched);
    }
}
