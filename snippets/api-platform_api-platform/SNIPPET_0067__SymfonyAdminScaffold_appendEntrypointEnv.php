<?php
/**
 * api-platform_api-platform:SNIPPET_0067
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyAdminScaffold.php
 * Linhas ......: 74-83
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds `VITE_ENTRYPOINT=...` to the admin app's `.env`. Idempotent:
 * a custom value is left untouched on re-run.
 */
public static function appendEntrypointEnv(string $existing, string $entrypoint): string
{
    if (preg_match('/^VITE_ENTRYPOINT=/m', $existing)) {
        return $existing;
    }
    $sep = '' === $existing || str_ends_with($existing, "\n") ? '' : "\n";
    return $existing . $sep . 'VITE_ENTRYPOINT=' . $entrypoint . "\n";
}
