<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0055
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 209-220
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Long Line, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param mixed $key
 * @throws CacheInvalidArgumentException
 */
protected function checkKey($key): string
{
    if (!is_string($key)) {
        throw new CacheInvalidArgumentException('Cache key must be a string.');
    }
    if ($key === '' || !preg_match('/^[A-Za-z0-9_.]{1,64}$/', $key)) {
        throw new CacheInvalidArgumentException("Invalid key: '{$key}'. Must be alphanumeric, can contain _ and . and can be maximum of 64 chars.");
    }
    return $key;
}
