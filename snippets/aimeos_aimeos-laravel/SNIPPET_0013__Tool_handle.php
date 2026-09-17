<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0013
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Mcp/Tool.php
 * Linhas ......: 41-54
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
