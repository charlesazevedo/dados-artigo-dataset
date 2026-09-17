<?php
/**
 * api-platform_api-platform:SNIPPET_0027
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelConfigPatcher.php
 * Linhas ......: 81-89
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<Node> $stmts
 */
private function findReturnedArray(array $stmts): ?Node\Expr\Array_
{
    $return = (new NodeFinder())->findFirstInstanceOf($stmts, Node\Stmt\Return_::class);
    if ($return instanceof Node\Stmt\Return_ && $return->expr instanceof Node\Expr\Array_) {
        return $return->expr;
    }
    return null;
}
