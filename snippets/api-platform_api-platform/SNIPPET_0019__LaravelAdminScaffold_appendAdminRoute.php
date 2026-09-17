<?php
/**
 * api-platform_api-platform:SNIPPET_0019
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 110-126
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Appends the `/admin/{path?}` route between Flex-style markers. Idempotent.
 */
public static function appendAdminRoute(string $routes): string
{
    if (str_contains($routes, self::ROUTE_START_MARKER)) {
        return $routes;
    }
    $prefix = match (true) {
        '' === $routes, str_ends_with($routes, "\n\n") => '',
        str_ends_with($routes, "\n") => "\n",
        default => "\n\n",
    };
    $block = self::ROUTE_START_MARKER . "\n" . "Route::get('/admin/{path?}', fn () => view('admin'))->where('path', '.*');\n" . self::ROUTE_END_MARKER . "\n";
    return $routes . $prefix . $block;
}
