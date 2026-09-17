<?php
/**
 * api-platform_api-platform:SNIPPET_0026
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelConfigPatcher.php
 * Linhas ......: 33-63
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string> $formats
 * @param array<string> $docs
 */
public function patch(string $source, array $formats, array $docs): string
{
    $parser = $this->createParser();
    $oldStmts = $parser->parse($source) ?? [];
    $oldTokens = $parser->getTokens();
    $traverser = new NodeTraverser();
    $traverser->addVisitor(new CloningVisitor());
    $newStmts = $traverser->traverse($oldStmts);
    $root = $this->findReturnedArray($newStmts);
    if (null === $root) {
        throw new RuntimeException('Expected a top-level "return [...]".');
    }
    $this->replaceFormats($root, $formats);
    if (!\in_array('swagger_ui', $docs, true)) {
        $this->disableSection($root, 'swagger_ui');
    }
    if (!\in_array('redoc', $docs, true)) {
        $this->disableSection($root, 'redoc');
    }
    if (!\in_array('scalar', $docs, true)) {
        $this->disableSection($root, 'scalar');
    }
    return (new PrettyPrinter\Standard())->printFormatPreserving($newStmts, $oldStmts, $oldTokens);
}
