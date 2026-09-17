<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0059
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/Cache/Cache.php
 * Linhas ......: 266-275
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param bool[]|int[] $booleans
 */
protected function checkReturn(array $booleans): bool
{
    foreach ($booleans as $boolean) {
        if (!$boolean) {
            return false;
        }
    }
    return true;
}
