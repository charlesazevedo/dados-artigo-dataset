<?php
/**
 * api-platform_api-platform:SNIPPET_0035
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/NextPwaScaffold.php
 * Linhas ......: 153-162
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function patchCorsAllowOriginEnv(string $content): string
{
    if (preg_match('/^CORS_ALLOW_ORIGIN=/m', $content)) {
        return $content;
    }
    $separator = str_ends_with($content, "\n") || '' === $content ? '' : "\n";
    return $content . $separator . "\nCORS_ALLOW_ORIGIN=" . self::CORS_ALLOW_ORIGIN . "\n";
}
