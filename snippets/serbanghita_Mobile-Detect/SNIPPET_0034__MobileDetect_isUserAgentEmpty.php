<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0034
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1276-1279
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function isUserAgentEmpty(): bool
{
    return $this->hasUserAgent() && $this->userAgent === '';
}
