<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0004
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ToolTest.php
 * Linhas ......: 22-34
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testHandle()
{
    if (!class_exists(\Laravel\Mcp\Server\Tool::class)) {
        $this->markTestSkipped('The optional laravel/mcp package is not installed');
    }
    $adapter = new \Aimeos\Shop\Mcp\Tool($this->createTool());
    $response = $adapter->handle(new \Laravel\Mcp\Request(['message' => 'Hello']));
    $this->assertInstanceOf(\Laravel\Mcp\ResponseFactory::class, $response);
    $this->assertSame(['message' => 'Hello'], $response->getStructuredContent());
    $this->assertFalse($response->responses()->first()->isError());
}
