<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0030
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1059-1073
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Construct an instance of this class.
 *
 * The bundled in-memory `Detection\Cache\Cache` is bounded by default
 * (see `Cache::DEFAULT_MAX_ENTRIES`) to prevent unbounded growth in
 * long-running PHP runtimes where one instance is reused across many
 * distinct User-Agents (see GHSA-mgj4-qjmw-v56v). To tune the cap, pass
 * `new Cache($n)` explicitly. To use a different backend (Redis, APCu,
 * Memcached, Filesystem), inject any PSR-16 `CacheInterface`; the
 * adapter's eviction policy is then the operator's responsibility.
 */
public function __construct(?CacheInterface $cache = null, array $config = [])
{
    // If no custom cache provided then use our own.
    $this->cache = $cache ?? new Cache();
    // Override config from user.
    $this->config = array_merge($this->config, $config);
    // Beware that if you use "autoInitOfHttpHeaders: false" and you forget to setUserAgent
    // to something other than a string, an MobileDetectException exception will be thrown.
    if ($this->config['autoInitOfHttpHeaders']) {
        $this->autoInitKnownHttpHeaders();
    }
}
