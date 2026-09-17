<?php
/**
 * api-platform_api-platform:SNIPPET_0033
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/NextPwaScaffold.php
 * Linhas ......: 101-110
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds `NEXT_PUBLIC_API_ENTRYPOINT=...` to the PWA `.env.local` so the
 * page targets the actual API URL chosen at install time. Idempotent: a
 * custom value is left untouched on re-run.
 */
public static function appendNextPublicApiEntrypointEnv(string $existing, string $entrypoint): string
{
    if (preg_match('/^NEXT_PUBLIC_API_ENTRYPOINT=/m', $existing)) {
        return $existing;
    }
    $sep = '' === $existing || str_ends_with($existing, "\n") ? '' : "\n";
    return $existing . $sep . 'NEXT_PUBLIC_API_ENTRYPOINT=' . $entrypoint . "\n";
}
