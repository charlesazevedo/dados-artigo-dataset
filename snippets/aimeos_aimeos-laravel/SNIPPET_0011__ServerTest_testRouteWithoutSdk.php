<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0011
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ServerTest.php
 * Linhas ......: 62-69
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testRouteWithoutSdk()
{
    if (class_exists(\Laravel\Mcp\Facades\Mcp::class)) {
        $this->markTestSkipped('The optional laravel/mcp package is installed');
    }
    $this->assertNull(app('router')->getRoutes()->getByName('aimeos_shop_mcp'));
}
