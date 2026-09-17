<?php
/**
 * spatie_laravel-permission:SNIPPET_0008
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: tests/TestSupport/TestHelper.php
 * Linhas ......: 9-26
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class TestHelper
{
    /**
     * @param  string  $middleware
     * @param  object  $parameter
     * @return int
     */
    public function testMiddleware($middleware, $parameter)
    {
        try {
            return $middleware->handle(new Request(), function () {
                return (new Response())->setContent('<html></html>');
            }, $parameter)->status();
        } catch (HttpException $e) {
            return $e->getStatusCode();
        }
    }
}
