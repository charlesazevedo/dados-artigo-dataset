<?php
/**
 * spatie_laravel-permission:SNIPPET_0007
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestCase.php
 * Linhas ......: 321-335
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

// //// TEST HELPERS
public function runMiddleware($middleware, $permission, $guard = null, bool $client = false)
{
    $request = new Request();
    if ($client) {
        $request->headers->set('Authorization', 'Bearer ' . str()->random(30));
    }
    try {
        return $middleware->handle($request, function () {
            return (new Response())->setContent('<html></html>');
        }, $permission, $guard)->status();
    } catch (UnauthorizedException $e) {
        return $e->getStatusCode();
    }
}
