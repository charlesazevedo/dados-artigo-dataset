<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0033
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1189-1208
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Retrieves a particular header. If it doesn't exist, no exception/error is caused.
 * Simply null is returned.
 *
 * @param string $header The name of the header to retrieve. Can be HTTP compliant such as
 *                       "User-Agent" or "X-Device-User-Agent" or can be php-esque with the
 *                       all-caps, HTTP_ prefixed, underscore separated awesomeness.
 *
 * @return string|null The value of the header.
 */
public function getHttpHeader(string $header): ?string
{
    // are we using PHP-flavored headers?
    if (!str_contains($header, '_')) {
        $header = str_replace('-', '_', $header);
        $header = strtoupper($header);
    }
    // test the alternate, too
    $altHeader = 'HTTP_' . $header;
    //Test both the regular and the HTTP_ prefix
    if (isset($this->httpHeaders[$header])) {
        return $this->httpHeaders[$header];
    } elseif (isset($this->httpHeaders[$altHeader])) {
        return $this->httpHeaders[$altHeader];
    }
    return null;
}
