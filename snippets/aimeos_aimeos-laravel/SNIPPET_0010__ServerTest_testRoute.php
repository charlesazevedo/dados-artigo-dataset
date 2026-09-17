<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0010
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ServerTest.php
 * Linhas ......: 48-59
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testRoute()
{
    if (!class_exists(\Laravel\Mcp\Facades\Mcp::class)) {
        $this->markTestSkipped('The optional laravel/mcp package is not installed');
    }
    $route = app('router')->getRoutes()->getByName('aimeos_shop_mcp');
    $this->assertNotNull($route);
    $this->assertSame('{site}/mcp', $route->uri());
    $this->assertSame(['POST'], $route->methods());
}
