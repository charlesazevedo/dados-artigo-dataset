<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0014
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/CacheTest.php
 * Linhas ......: 506-516
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testCacheConstructorAcceptsCustomMaxEntries(): void
{
    $cache = new Cache(5);
    $this->assertSame(5, $cache->getMaxEntries());
    for ($i = 0; $i < 10; $i++) {
        $cache->set('k_' . $i, $i, 3600);
    }
    $this->assertCount(5, $cache->getKeys());
}
