<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0012
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Mcp/Tool.php
 * Linhas ......: 19-74
 * Tipo ........: class
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adapts one framework-neutral Aimeos tool to the Laravel MCP runtime
 */
class Tool extends \Laravel\Mcp\Server\Tool
{
    public function __construct(private \Aimeos\Admin\Mcp\Tool $tool)
    {
    }
    public function description(): string
    {
        return $this->tool->description();
    }
    public function name(): string
    {
        return $this->tool->name();
    }
    /**
     * Executes the native Aimeos validation, authorization and tool action.
     */
    public function handle(Request $request): Response|ResponseFactory
    {
        try {
            $result = $this->tool->execute($request->all());
        } catch (\Aimeos\Admin\Mcp\Exception $e) {
            return Response::error($e->getMessage());
        }
        if ($result === []) {
            return Response::make(Response::text('[]'))->withStructuredContent($result);
        }
        return Response::structured($result);
    }
    /**
     * Returns the native JSON schema and behavior hints without translating them.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $schema = $this->tool->schema()->toArray();
        $schema['properties'] ??= (object) [];
        return ['name' => $this->name(), 'description' => $this->description(), 'inputSchema' => $schema, 'annotations' => $this->tool->annotations()];
    }
}
