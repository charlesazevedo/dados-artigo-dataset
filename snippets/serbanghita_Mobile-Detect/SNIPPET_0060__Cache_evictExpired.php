<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0060
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 310-323
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Evict all expired items from the cache.
 *
 * Removes only entries whose TTL has already elapsed (`ttl <= time()`).
 * Entries with a null TTL or a TTL still in the future are kept.
 *
 * This is bounded by *expiration*, not by *cardinality*: under the default
 * cacheTtl of 86400 seconds, repeated calls during a single run typically
 * evict zero entries. For cardinality bounding (the case that matters in
 * long-running workers facing attacker-controlled keys) the in-memory
 * Cache enforces a hard cap; see $maxEntries / the constructor.
 *
 * @return int Number of items evicted
 */
public function evictExpired(): int
{
    $evicted = 0;
    $now = time();
    foreach ($this->cache as $key => $item) {
        if ($item['ttl'] !== null && $item['ttl'] <= $now) {
            unset($this->cache[$key]);
            $evicted++;
        }
    }
    return $evicted;
}
