<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0012
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/CacheTest.php
 * Linhas ......: 408-435
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Regression test for https://github.com/serbanghita/Mobile-Detect/issues/989
 *
 * Cache must remain LSP-compatible with PSR-16 v1 (untyped parameters) so it
 * loads cleanly in hosts where another plugin has registered an older
 * Psr\SimpleCache\CacheInterface. Re-adding scalar type declarations on the
 * listed parameters will break that at class load with a fatal error.
 */
public function testPublicMethodParametersAreUntypedForPsr16V1Compatibility(): void
{
    // [method => parameter index] pairs that MUST have no type declaration.
    $untypedSlots = [
        ['get', 0],
        // $key
        ['set', 0],
        // $key
        ['set', 2],
        // $ttl
        ['delete', 0],
        // $key
        ['has', 0],
        // $key
        ['getMultiple', 0],
        // $keys
        ['setMultiple', 0],
        // $values
        ['setMultiple', 1],
        // $ttl
        ['deleteMultiple', 0],
    ];
    foreach ($untypedSlots as [$method, $index]) {
        $param = (new \ReflectionMethod(Cache::class, $method))->getParameters()[$index];
        self::assertFalse($param->hasType(), sprintf('Cache::%s() parameter $%s must have no type declaration for PSR-16 v1 LSP compatibility, got: %s', $method, $param->getName(), (string) $param->getType()));
    }
}
