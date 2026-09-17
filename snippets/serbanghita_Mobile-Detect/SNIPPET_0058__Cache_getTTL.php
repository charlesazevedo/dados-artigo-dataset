<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0058
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 249-261
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getTTL(DateInterval|int|null $ttl): ?int
{
    if ($ttl instanceof DateInterval) {
        return (new DateTime())->add($ttl)->getTimestamp() - time();
    }
    // We treat 0 as a valid value.
    if (is_int($ttl)) {
        return $ttl;
    }
    return null;
}
