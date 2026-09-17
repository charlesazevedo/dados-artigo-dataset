<?php
/**
 * api-platform_api-platform:SNIPPET_0063
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelScaffold.php
 * Linhas ......: 124-135
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function patchAppUrl(string $projectDir): void
{
    $envFile = $projectDir . '/.env';
    if (!is_file($envFile)) {
        return;
    }
    $content = (string) file_get_contents($envFile);
    $patched = self::patchAppUrlEnv($content, 'http://localhost:8000');
    if ($patched !== $content) {
        FileWriter::write($envFile, $patched);
    }
}
