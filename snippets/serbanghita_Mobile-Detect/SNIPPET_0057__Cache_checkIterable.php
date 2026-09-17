<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0057
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 240-247
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param mixed $iterable
 * @return iterable<mixed>
 * @throws CacheInvalidArgumentException
 */
protected function checkIterable($iterable, string $argName): iterable
{
    if (!is_iterable($iterable)) {
        throw new CacheInvalidArgumentException(sprintf('%s must be iterable.', ucfirst($argName)));
    }
    return $iterable;
}
