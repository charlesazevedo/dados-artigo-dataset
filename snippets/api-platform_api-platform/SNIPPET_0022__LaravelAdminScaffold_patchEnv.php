<?php
/**
 * api-platform_api-platform:SNIPPET_0022
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 154-165
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function patchEnv(string $projectDir): void
{
    $envFile = $projectDir . '/.env';
    if (!is_file($envFile)) {
        return;
    }
    $existing = (string) file_get_contents($envFile);
    $patched = self::appendViteEntrypointEnv($existing, '/api');
    if ($patched !== $existing) {
        FileWriter::write($envFile, $patched);
    }
}
