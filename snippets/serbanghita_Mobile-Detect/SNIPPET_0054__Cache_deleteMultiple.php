<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0054
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 194-203
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param iterable<string> $keys
 * @throws CacheInvalidArgumentException
 */
public function deleteMultiple($keys): bool
{
    $keys = $this->checkIterable($keys, 'keys');
    foreach ($keys as $key) {
        $this->delete($key);
    }
    return true;
}
