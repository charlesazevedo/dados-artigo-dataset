<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0050
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 79-106
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Long Line, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string                $key
 * @param mixed                 $value
 * @param int|DateInterval|null $ttl
 * @throws CacheInvalidArgumentException
 */
public function set($key, mixed $value, $ttl = null): bool
{
    $key = $this->checkKey($key);
    $ttl = $this->checkTtl($ttl);
    // From https://www.php-fig.org/psr/psr-16/ "Definitions" -> "Expiration"
    // If a negative or zero TTL is provided, the item MUST be deleted from the cache if it exists, as it is expired already.
    if (is_int($ttl) && $ttl <= 0) {
        $this->deleteSingle($key);
        return false;
    }
    $ttl = $this->getTTL($ttl);
    if ($ttl !== null) {
        $ttl = time() + $ttl;
    }
    // FIFO eviction: if inserting a new key would exceed the cap, drop the oldest first.
    // Overwriting an existing key never triggers eviction.
    if (!isset($this->cache[$key]) && count($this->cache) >= $this->maxEntries) {
        unset($this->cache[array_key_first($this->cache)]);
    }
    $this->cache[$key] = ['ttl' => $ttl, 'content' => $value];
    return true;
}
