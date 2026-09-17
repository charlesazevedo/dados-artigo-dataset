<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0051
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 140-153
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Dead Code, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string $key
 * @throws CacheInvalidArgumentException
 */
public function has($key): bool
{
    $key = $this->checkKey($key);
    if (isset($this->cache[$key])) {
        if ($this->cache[$key]['ttl'] === null || $this->cache[$key]['ttl'] > time()) {
            return true;
        }
        $this->deleteSingle($key);
    }
    return false;
}
