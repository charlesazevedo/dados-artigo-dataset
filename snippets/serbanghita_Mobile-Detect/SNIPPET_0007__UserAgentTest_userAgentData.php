<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0007
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/UserAgentTest.php
 * Linhas ......: 151-158
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function userAgentData(): array
{
    if (!count(self::$userAgentList)) {
        self::setUpBeforeClass();
    }
    return self::$userAgentList;
}
