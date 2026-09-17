<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0003
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/Benchmark/MobileDetectBench.php
 * Linhas ......: 57-82
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @throws MobileDetectException
 */
public function setUpMatchOnlyWorst(): void
{
    $this->detect = new MobileDetect();
    $this->detect->setUserAgent(self::UA_KT107);
    $this->userAgent = self::UA_KT107;
    $tablets = MobileDetect::getTabletDevices();
    $lastKey = array_key_last($tablets);
    if ($lastKey === null) {
        throw new RuntimeException('MobileDetect::getTabletDevices() returned empty.');
    }
    // Self-audit: UA_KT107 must still match the last tablet key (historically
    // GenericTablet). If a future release reorders or replaces that key, fail
    // loudly so the fixture gets updated instead of measuring the wrong regex.
    if (!$this->detect->is($lastKey)) {
        throw new RuntimeException(sprintf('Worst-case UA "%s" no longer matches the last tablet rule "%s" - pick a new fixture.', self::UA_KT107, $lastKey));
    }
    $last = $tablets[$lastKey];
    $this->regex = is_array($last) ? implode('|', $last) : (string) $last;
}
