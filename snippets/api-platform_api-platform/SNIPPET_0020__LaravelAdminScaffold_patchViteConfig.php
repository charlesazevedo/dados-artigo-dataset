<?php
/**
 * api-platform_api-platform:SNIPPET_0020
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 128-139
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function patchViteConfig(string $projectDir): void
{
    $viteConfig = $projectDir . '/vite.config.js';
    if (!is_file($viteConfig)) {
        throw new RuntimeException(sprintf('Could not find %s.', $viteConfig));
    }
    $patched = $this->vitePatcher->patch((string) file_get_contents($viteConfig), 'resources/js/admin/main.tsx');
    FileWriter::write($viteConfig, $patched);
}
