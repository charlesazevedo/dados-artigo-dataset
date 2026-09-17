<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0036
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1361-1380
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Unnecessary Else, Poor Naming, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check the HTTP headers for signs of mobile.
 * This is the fastest mobile check possible; it's used
 * inside isMobile() method.
 *
 * @return bool
 */
public function checkHttpHeadersForMobile(): bool
{
    foreach ($this->getMobileHeaders() as $mobileHeader => $matchType) {
        if (isset($this->httpHeaders[$mobileHeader])) {
            if (isset($matchType['matches']) && is_array($matchType['matches'])) {
                foreach ($matchType['matches'] as $_match) {
                    if (str_contains($this->httpHeaders[$mobileHeader], $_match)) {
                        return true;
                    }
                }
                return false;
            } else {
                return true;
            }
        }
    }
    return false;
}
