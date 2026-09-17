<?php
/**
 * api-platform_api-platform:SNIPPET_0054
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/AgentsScaffold.php
 * Linhas ......: 52-63
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private static function download(): ?string
{
    $context = stream_context_create(['http' => ['timeout' => 5, 'header' => 'User-Agent: api-platform-installer']]);
    $content = @file_get_contents(self::SKILLSET_AGENTS_URL, false, $context);
    return false === $content ? null : $content;
}
