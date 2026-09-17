<?php
/**
 * api-platform_api-platform:SNIPPET_0017
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 73-82
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds `VITE_ENTRYPOINT=...` to the project `.env` so the admin app
 * (served by Laravel at /admin) reaches the API under its route_prefix.
 * Idempotent: a custom value is left untouched on re-run.
 */
public static function appendViteEntrypointEnv(string $existing, string $entrypoint): string
{
    if (preg_match('/^VITE_ENTRYPOINT=/m', $existing)) {
        return $existing;
    }
    $sep = '' === $existing || str_ends_with($existing, "\n") ? '' : "\n";
    return $existing . $sep . 'VITE_ENTRYPOINT=' . $entrypoint . "\n";
}
