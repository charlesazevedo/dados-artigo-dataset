<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0007
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ToolTest.php
 * Linhas ......: 101-108
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function run(array $arguments): array
{
    if ($arguments['message'] === '') {
        return [];
    }
    return ['message' => $arguments['message']];
}
