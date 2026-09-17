<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0053
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 177-188
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param iterable<string, mixed> $values
 * @param int|DateInterval|null   $ttl
 * @throws CacheInvalidArgumentException
 */
public function setMultiple($values, $ttl = null): bool
{
    $values = $this->checkIterable($values, 'values');
    $ttl = $this->checkTtl($ttl);
    $return = [];
    foreach ($values as $key => $value) {
        $return[] = $this->set($key, $value, $ttl);
    }
    return $this->checkReturn($return);
}
