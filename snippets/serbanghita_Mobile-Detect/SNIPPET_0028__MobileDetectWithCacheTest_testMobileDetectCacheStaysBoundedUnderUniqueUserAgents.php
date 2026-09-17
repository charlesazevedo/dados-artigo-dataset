<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0028
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectWithCacheTest.php
 * Linhas ......: 144-157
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
 * Reusing a single MobileDetect instance across many distinct User-Agents
 * (the documented long-running worker pattern) must not grow the in-memory
 * cache without bound. The bundled Cache caps itself at
 * Cache::DEFAULT_MAX_ENTRIES with FIFO eviction.
 *
 * @throws MobileDetectException
 */
public function testMobileDetectCacheStaysBoundedUnderUniqueUserAgents(): void
{
    $detect = new MobileDetect(null, ['autoInitOfHttpHeaders' => false]);
    for ($i = 0; $i < 2000; $i++) {
        $detect->setUserAgent('Mozilla/5.0 Android attacker-' . str_pad((string) $i, 8, '0', STR_PAD_LEFT));
        $detect->isMobile();
        $detect->isTablet();
    }
    $cache = $detect->getCache();
    $this->assertInstanceOf(Cache::class, $cache);
    $this->assertLessThanOrEqual(Cache::DEFAULT_MAX_ENTRIES, count($cache->getKeys()));
}
