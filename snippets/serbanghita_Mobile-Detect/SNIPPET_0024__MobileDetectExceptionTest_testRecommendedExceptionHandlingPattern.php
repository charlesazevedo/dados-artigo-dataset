<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0024
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 248-276
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test exception handling pattern for applications.
 *
 * This demonstrates the recommended way to handle MobileDetect exceptions
 * and extract debugging information from the chain.
 */
public function testRecommendedExceptionHandlingPattern(): void
{
    $originalException = new CacheException('Cache backend failure');
    $failingCache = $this->createFailingCache($originalException);
    $detect = new MobileDetect($failingCache);
    $detect->setUserAgent('Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)');
    $errorInfo = null;
    try {
        $detect->isMobile();
    } catch (MobileDetectException $e) {
        // Recommended pattern: extract structured error information
        $errorInfo = ['error_code' => $e->getCode(), 'error_type' => $this->getErrorTypeFromCode($e->getCode()), 'message' => $e->getMessage(), 'root_cause' => $this->getRootCause($e)->getMessage(), 'chain_depth' => count($this->buildExceptionChain($e))];
    }
    $this->assertNotNull($errorInfo);
    $this->assertEquals(MobileDetectExceptionCode::IS_MOBILE_ERR, $errorInfo['error_code']);
    $this->assertEquals('cache_error_mobile', $errorInfo['error_type']);
    $this->assertEquals('Cache backend failure', $errorInfo['root_cause']);
    $this->assertEquals(2, $errorInfo['chain_depth']);
}
