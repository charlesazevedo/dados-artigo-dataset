<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0002
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/Benchmark/MobileDetectBench.php
 * Linhas ......: 43-52
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

// --- setUp methods used by @BeforeMethods (run once per iteration) ---
/**
 * @throws MobileDetectException
 */
public function setUpMatchOnlyBest(): void
{
    $this->detect = new MobileDetect();
    $this->detect->setUserAgent(self::UA_IPHONE);
    $this->userAgent = self::UA_IPHONE;
    $phones = MobileDetect::getPhoneDevices();
    $first = reset($phones);
    $this->regex = is_array($first) ? implode('|', $first) : (string) $first;
}
