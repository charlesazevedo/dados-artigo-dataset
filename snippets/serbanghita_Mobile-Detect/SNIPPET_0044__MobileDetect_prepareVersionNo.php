<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0044
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1653-1663
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Prepare the version number.
 * @todo Remove the error suppression from str_replace() call.
 *
 * @param string $ver The string version, like "2.6.21.2152";
 * @return float
 */
public function prepareVersionNo(string $ver): float
{
    $ver = str_replace(['_', ' ', '/'], '.', $ver);
    $arrVer = explode('.', $ver, 2);
    if (isset($arrVer[1])) {
        $arrVer[1] = str_replace('.', '', $arrVer[1]);
        // @todo: treat strings versions.
    }
    return (float) implode('.', $arrVer);
}
