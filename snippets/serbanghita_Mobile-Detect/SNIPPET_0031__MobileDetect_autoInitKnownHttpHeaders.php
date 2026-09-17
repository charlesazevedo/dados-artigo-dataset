<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0031
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1092-1120
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * On startup Mobile Detect library will auto-initiate from the existing
 * HTTP headers extracted from $_SERVER.
 *
 * @return void
 */
public function autoInitKnownHttpHeaders(): void
{
    // Go through known HTTP headers that we care about.
    // See "4.1.18. Protocol-Specific Meta-Variables" of http://www.faqs.org/rfcs/rfc3875.html
    $knownHttpHeaders = array_merge(array_values(static::$knownUserAgentHttpHeaders), array_keys(static::$knownMobilePositiveHeaders), array_values(static::$knownCloudFrontHeaders));
    // Did not iterate through global $_SERVER to find ['HTTP...'] header values
    // because it's very slow and on some servers it can have more than 50 worthless keys.
    //        $httpHeaders = array_filter($_SERVER, function ($key) {
    //            return str_starts_with($key, 'HTTP_');
    //        }, ARRAY_FILTER_USE_KEY);
    $httpHeaders = [];
    foreach ($knownHttpHeaders as $headerName) {
        if (isset($_SERVER[$headerName])) {
            $httpHeaders[$headerName] = $_SERVER[$headerName];
        }
    }
    $this->setHttpHeaders($httpHeaders);
    // Set the User-Agent even if it's an empty string so that "autoInitOfHttpHeaders" doesn't throw an exception.
    // https://github.com/serbanghita/Mobile-Detect/issues/946#issuecomment-1885675939
    if (!$this->hasUserAgent()) {
        $this->setUserAgent("");
    }
}
