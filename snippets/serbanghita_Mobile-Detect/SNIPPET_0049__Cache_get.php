<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0049
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 58-71
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string $key
 * @param mixed  $default
 * @return mixed
 * @throws CacheInvalidArgumentException
 */
public function get($key, mixed $default = null): mixed
{
    $key = $this->checkKey($key);
    if (isset($this->cache[$key])) {
        if ($this->cache[$key]['ttl'] === null || $this->cache[$key]['ttl'] > time()) {
            return $this->cache[$key]['content'];
        }
        $this->deleteSingle($key);
    }
    return $default;
}
