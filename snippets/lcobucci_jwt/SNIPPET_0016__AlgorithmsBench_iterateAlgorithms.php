<?php
/**
 * lcobucci_jwt:SNIPPET_0016
 *
 * Repositório .: lcobucci/jwt
 * Arquivo .....: tests/Benchmark/AlgorithmsBench.php
 * Linhas ......: 153-158
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @return iterable<string, array{algorithm: string}> */
private function iterateAlgorithms(string $family): iterable
{
    foreach (self::SUPPORTED_ALGORITHMS[$family] ?? [] as $algorithm) {
        yield $algorithm => ['algorithm' => $algorithm];
    }
}
