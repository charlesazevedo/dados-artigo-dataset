<?php
/**
 * api-platform_api-platform:SNIPPET_0061
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelScaffold.php
 * Linhas ......: 98-107
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Sets APP_URL to match the `php artisan serve` default port so the Vite
 * plugin advertises the URL the user will actually load in the browser.
 * Idempotent: only rewrites a bare `http://localhost` (Laravel default).
 */
public static function patchAppUrlEnv(string $envContent, string $appUrl): string
{
    // `\r?` keeps the patch working on CRLF-encoded .env files (Windows
    // editors, .env shipped via Composer on a non-Unix host).
    return preg_replace('/^APP_URL=http:\/\/localhost\r?$/m', 'APP_URL=' . $appUrl, $envContent) ?? $envContent;
}
