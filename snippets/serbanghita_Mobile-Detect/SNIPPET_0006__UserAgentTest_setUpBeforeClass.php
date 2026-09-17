<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0006
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/UserAgentTest.php
 * Linhas ......: 128-149
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function setUpBeforeClass(): void
{
    //generate json file first
    self::generateJson();
    //get the generated JSON data
    $json = self::$json;
    //make a list that is usable by functions (THE ORDER OF THE KEYS MATTERS!)
    foreach ($json as $userAgent) {
        $tmp = array();
        $tmp[] = $userAgent['user_agent'] ?? null;
        $tmp[] = $userAgent['mobile'] ?? null;
        $tmp[] = $userAgent['tablet'] ?? null;
        $tmp[] = $userAgent['version'] ?? null;
        $tmp[] = $userAgent['model'] ?? null;
        $tmp[] = $userAgent['vendor'] ?? null;
        $tmp[] = $userAgent['vendorCheck'] ?? null;
        self::$userAgentList[] = $tmp;
    }
}
