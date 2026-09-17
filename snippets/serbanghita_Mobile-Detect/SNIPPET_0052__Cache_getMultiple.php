<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0052
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 160-170
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param iterable<string> $keys
 * @param mixed            $default
 * @throws CacheInvalidArgumentException
 */
public function getMultiple($keys, mixed $default = null): iterable
{
    $keys = $this->checkIterable($keys, 'keys');
    $data = [];
    foreach ($keys as $key) {
        $data[$key] = $this->get($key, $default);
    }
    return $data;
}
