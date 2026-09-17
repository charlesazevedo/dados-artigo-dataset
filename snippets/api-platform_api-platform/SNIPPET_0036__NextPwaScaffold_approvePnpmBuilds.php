<?php
/**
 * api-platform_api-platform:SNIPPET_0036
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/NextPwaScaffold.php
 * Linhas ......: 164-180
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function approvePnpmBuilds(string $pwaDir): bool
{
    $workspaceFile = $pwaDir . '/pnpm-workspace.yaml';
    if (!is_file($workspaceFile)) {
        return false;
    }
    $content = (string) file_get_contents($workspaceFile);
    $patched = self::approvePnpmWorkspaceBuilds($content);
    if ($patched === $content) {
        return false;
    }
    FileWriter::write($workspaceFile, $patched);
    return true;
}
