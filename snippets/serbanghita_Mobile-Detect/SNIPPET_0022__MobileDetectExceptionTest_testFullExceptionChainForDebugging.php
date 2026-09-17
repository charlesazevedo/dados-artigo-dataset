<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0022
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 183-215
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test full exception chain tracing for debugging purposes.
 *
 * This test demonstrates how to trace the complete exception chain
 * from MobileDetectException back to the root cause.
 */
public function testFullExceptionChainForDebugging(): void
{
    // Simulate a multi-level exception chain (e.g., network -> cache -> MobileDetect)
    $rootCause = new \RuntimeException('Connection refused to 127.0.0.1:6379');
    $cacheException = new CacheException('Failed to connect to Redis', 0, $rootCause);
    $failingCache = $this->createFailingCache($cacheException);
    $detect = new MobileDetect($failingCache);
    $detect->setUserAgent('Mozilla/5.0 (Linux; Android 11; Pixel 5)');
    try {
        $detect->isMobile();
        $this->fail('Expected MobileDetectException was not thrown');
    } catch (MobileDetectException $e) {
        // Build the full exception chain for debugging
        $chain = $this->buildExceptionChain($e);
        // Verify chain length (MobileDetectException -> CacheException -> RuntimeException)
        $this->assertCount(3, $chain, 'Exception chain should have 3 levels');
        // Verify chain types
        $this->assertInstanceOf(MobileDetectException::class, $chain[0]);
        $this->assertInstanceOf(CacheException::class, $chain[1]);
        $this->assertInstanceOf(\RuntimeException::class, $chain[2]);
        // Verify we can identify the root cause
        $rootCauseFromChain = end($chain);
        $this->assertEquals('Connection refused to 127.0.0.1:6379', $rootCauseFromChain->getMessage());
        // Verify exception codes are preserved in the chain
        $this->assertEquals(MobileDetectExceptionCode::IS_MOBILE_ERR, $chain[0]->getCode());
    }
}
