<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0003
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ToolTest.php
 * Linhas ......: 5-19
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testDefinition()
{
    if (!class_exists(\Laravel\Mcp\Server\Tool::class)) {
        $this->markTestSkipped('The optional laravel/mcp package is not installed');
    }
    $tool = $this->createTool();
    $adapter = new \Aimeos\Shop\Mcp\Tool($tool);
    $definition = $adapter->toArray();
    $this->assertSame('test-echo', $definition['name']);
    $this->assertSame('Returns the supplied message.', $definition['description']);
    $this->assertSame($tool->schema()->toArray(), $definition['inputSchema']);
    $this->assertSame($tool->annotations(), $definition['annotations']);
}
