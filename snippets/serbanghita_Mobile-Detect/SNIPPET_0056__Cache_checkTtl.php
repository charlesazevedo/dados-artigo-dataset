<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0056
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 226-233
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param mixed $ttl
 * @throws CacheInvalidArgumentException
 */
protected function checkTtl($ttl): int|DateInterval|null
{
    if ($ttl !== null && !is_int($ttl) && !$ttl instanceof DateInterval) {
        throw new CacheInvalidArgumentException('TTL must be null, int, or DateInterval.');
    }
    return $ttl;
}
