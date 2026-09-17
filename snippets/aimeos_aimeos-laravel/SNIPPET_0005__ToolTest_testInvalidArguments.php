<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0005
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ToolTest.php
 * Linhas ......: 37-49
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testInvalidArguments()
{
    if (!class_exists(\Laravel\Mcp\Server\Tool::class)) {
        $this->markTestSkipped('The optional laravel/mcp package is not installed');
    }
    $adapter = new \Aimeos\Shop\Mcp\Tool($this->createTool());
    $response = $adapter->handle(new \Laravel\Mcp\Request());
    $this->assertInstanceOf(\Laravel\Mcp\Response::class, $response);
    $this->assertTrue($response->isError());
    $this->assertStringContainsString('Invalid arguments', (string) $response->content());
}
