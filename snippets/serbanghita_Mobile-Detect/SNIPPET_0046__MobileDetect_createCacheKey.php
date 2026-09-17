<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0046
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1723-1737
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates the cache key string based on the defined fn.
 * Function can be customized in the constructor. See `$config['cacheKeyFn']`.
 *
 * @throws CacheException
 */
protected function createCacheKey(string $key): string
{
    $userAgentKey = $this->hasUserAgent() ? $this->userAgent : '';
    $httpHeadersKey = $this->hasHttpHeaders() ? static::flattenHeaders($this->httpHeaders) : '';
    $cacheKey = "{$key}:{$userAgentKey}:{$httpHeadersKey}";
    $cacheKeyFn = $this->config['cacheKeyFn'];
    if (!is_callable($cacheKeyFn)) {
        throw new CacheException('cacheKeyFn is not a function.');
    }
    return call_user_func($cacheKeyFn, $cacheKey);
}
