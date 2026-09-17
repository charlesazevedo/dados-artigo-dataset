<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0040
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1524-1550
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Poor Naming, Long Line, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if a rule (e.g. isIphone, isIOS, etc.) matches its regex against the User-Agent.
 *
 * @param string $ruleName
 * @return bool
 * @throws MobileDetectException
 */
public function is(string $ruleName): bool
{
    if (!$this->hasUserAgent()) {
        throw new MobileDetectException('No user-agent has been set.', MobileDetectExceptionCode::INVALID_USER_AGENT_ERR);
    }
    if ($this->isUserAgentEmpty()) {
        return false;
    }
    // Cache check.
    try {
        $cacheKey = $this->createCacheKey($ruleName);
        $cacheItem = $this->cache->get($cacheKey);
        if ($cacheItem !== null) {
            return $cacheItem;
        }
        $result = $this->matchUserAgentWithRule($ruleName);
        // Cache save.
        $this->cache->set($cacheKey, $result, $this->config['cacheTtl']);
        return $result;
    } catch (CacheInvalidArgumentException|CacheException|PsrInvalidArgumentException $e) {
        throw new MobileDetectException("Cache problem in is(): {$e->getMessage()}", MobileDetectExceptionCode::IS_MAGIC_ERR, $e);
    }
}
