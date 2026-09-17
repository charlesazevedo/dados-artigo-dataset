<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0002
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: tests/Mcp/ToolTest.php
 * Linhas ......: 81-109
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class McpEchoTool extends \Aimeos\Admin\Mcp\Tool
{
    protected const ACTION = 'echo';
    protected const DOMAIN = 'test';
    public function description(): string
    {
        return 'Returns the supplied message.';
    }
    public function schema(): \Aimeos\Prisma\Schema\Schema
    {
        return $this->objectSchema(['message' => \Aimeos\Prisma\Schema\Schema::string()->required()]);
    }
    protected function run(array $arguments): array
    {
        if ($arguments['message'] === '') {
            return [];
        }
        return ['message' => $arguments['message']];
    }
}
