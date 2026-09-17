<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0011
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/integration/TypedTagsTest.php
 * Linhas ......: 180-189
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function invalidFormatsProvider(): \Generator
{
    foreach (['<', '{', '('] as $badChar) {
        yield "invalid format open {$badChar}" => ["array{$badChar}\\fooo"];
    }
    foreach (['>', '}', ')'] as $badChar) {
        yield "invalid format close {$badChar}" => ["array\\fooo{$badChar}"];
    }
}
