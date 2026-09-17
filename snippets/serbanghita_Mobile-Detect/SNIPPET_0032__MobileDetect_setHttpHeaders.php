<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0032
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1128-1157
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Confusing Use Of Comments
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the HTTP Headers. Must be PHP-flavored. This method will reset existing headers.
 *
 * @param array $httpHeaders The headers to set. If null, then using PHP's _SERVER to extract
 *                           the headers. The default null is left for backwards compatibility.
 */
public function setHttpHeaders(array $httpHeaders = []): void
{
    $this->httpHeaders = $httpHeaders;
    // Don't process any further if no actual HTTP headers were set.
    if (count($httpHeaders) === 0) {
        return;
    }
    // Setting new HTTP headers automatically resets the User-Agent.
    // Set current User-Agent from known User-Agent-like HTTP header(s).
    $userAgent = "";
    foreach ($this->getUaHttpHeaders() as $altHeader) {
        if (!empty($this->httpHeaders[$altHeader])) {
            $userAgent .= $this->httpHeaders[$altHeader] . " ";
        }
    }
    if (!empty($userAgent)) {
        $this->setUserAgent($userAgent);
    }
    // Override User-Agent string if 'Amazon Cloudfront' specific HTTP headers are present.
    if ($this->hasHttpHeader(static::$knownCloudFrontHeaders[0]) || $this->hasHttpHeader(static::$knownCloudFrontHeaders[1])) {
        $this->setUserAgent(static::$cloudFrontUA);
    }
}
