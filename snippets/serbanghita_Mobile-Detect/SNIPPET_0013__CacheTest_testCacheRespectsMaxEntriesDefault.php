<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0013
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/CacheTest.php
 * Linhas ......: 481-490
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Regression test for GHSA-mgj4-qjmw-v56v.
 *
 * Inserting more unique keys than the default cap must not grow the cache
 * past the cap. This is the core guarantee that prevents unbounded memory
 * growth in long-running workers when keys are influenced by external input
 * (e.g. attacker-supplied User-Agent strings).
 */
public function testCacheRespectsMaxEntriesDefault(): void
{
    $this->assertSame(Cache::DEFAULT_MAX_ENTRIES, $this->cache->getMaxEntries());
    for ($i = 0; $i < Cache::DEFAULT_MAX_ENTRIES + 500; $i++) {
        $this->cache->set('k_' . $i, $i, 3600);
    }
    $this->assertCount(Cache::DEFAULT_MAX_ENTRIES, $this->cache->getKeys());
}
