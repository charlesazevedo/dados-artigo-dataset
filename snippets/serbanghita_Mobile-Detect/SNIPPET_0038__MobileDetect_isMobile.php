<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0038
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1409-1447
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Long Line, Unnecessary Else, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the device is mobile.
 * Returns true if any type of mobile device detected, including special ones
 * @return bool
 * @throws MobileDetectException
 */
public function isMobile(): bool
{
    if (!$this->hasUserAgent()) {
        throw new MobileDetectException('No valid user-agent has been set.', MobileDetectExceptionCode::INVALID_USER_AGENT_ERR);
    }
    if ($this->isUserAgentEmpty()) {
        return false;
    }
    // Cache check.
    try {
        $cacheKey = $this->createCacheKey("mobile");
        $cacheItem = $this->cache->get($cacheKey);
        if ($cacheItem !== null) {
            return $cacheItem;
        }
        // Special case: Amazon CloudFront mobile viewer
        if ($this->getUserAgent() === static::$cloudFrontUA && $this->getHttpHeader('HTTP_CLOUDFRONT_IS_MOBILE_VIEWER') === 'true') {
            $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
            return true;
        }
        if ($this->hasHttpHeaders() && $this->checkHttpHeadersForMobile()) {
            $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
            return true;
        } else {
            $result = $this->matchUserAgentWithFirstFoundMatchingRule();
            $this->cache->set($cacheKey, $result, $this->config['cacheTtl']);
            return $result;
        }
    } catch (CacheInvalidArgumentException|CacheException|PsrInvalidArgumentException $e) {
        throw new MobileDetectException("Cache problem in isMobile(): {$e->getMessage()}", MobileDetectExceptionCode::IS_MOBILE_ERR, $e);
    }
}
