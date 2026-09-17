<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0039
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1455-1515
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Null Safety, Commented Out Code, Poor Naming, Dead Code, Complex Method, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the device is a tablet.
 * Return true if any type of tablet device is detected.
 * @return bool
 * @throws MobileDetectException
 */
public function isTablet(): bool
{
    if (!$this->hasUserAgent()) {
        throw new MobileDetectException('No user-agent has been set.', MobileDetectExceptionCode::INVALID_USER_AGENT_ERR);
    }
    if ($this->isUserAgentEmpty()) {
        return false;
    }
    // Cache check.
    try {
        $cacheKey = $this->createCacheKey("tablet");
        $cacheItem = $this->cache->get($cacheKey);
        if ($cacheItem !== null) {
            return $cacheItem;
        }
        // Special case: Amazon CloudFront mobile viewer
        if ($this->getUserAgent() === static::$cloudFrontUA && $this->getHttpHeader('HTTP_CLOUDFRONT_IS_TABLET_VIEWER') === 'true') {
            $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
            return true;
        }
        foreach (static::$tabletDevices as $_regex) {
            $regexString = $_regex;
            // "regex" is array of "strings"
            if (is_array($_regex)) {
                $regexString = implode("|", $_regex);
            }
            if ($this->match($regexString, $this->getUserAgent())) {
                $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
                return true;
            }
            //                if (is_array($_regex)) {
            //                    foreach ($_regex as $regexString) {
            //                        $result = $this->match($regexString, $this->getUserAgent());
            //                        if ($result) {
            //                            $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
            //                            return true;
            //                        }
            //                    }
            //                } else {
            //                    // assume the regex is a "string"
            //                    if ($this->match($_regex, $this->getUserAgent())) {
            //                        $this->cache->set($cacheKey, true, $this->config['cacheTtl']);
            //                        return true;
            //                    }
            //                }
        }
        $this->cache->set($cacheKey, false, $this->config['cacheTtl']);
        return false;
    } catch (CacheInvalidArgumentException|CacheException|PsrInvalidArgumentException $e) {
        throw new MobileDetectException("Cache problem in isTablet(): {$e->getMessage()}", MobileDetectExceptionCode::IS_TABLET_ERR, $e);
    }
}
