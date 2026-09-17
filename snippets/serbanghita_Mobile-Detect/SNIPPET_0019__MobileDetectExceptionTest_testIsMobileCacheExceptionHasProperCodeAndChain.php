<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0019
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 85-117
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test that isMobile() cache exception includes IS_MOBILE_ERR code and chains the original exception.
 */
public function testIsMobileCacheExceptionHasProperCodeAndChain(): void
{
    $originalException = new CacheException('Simulated cache failure in get()');
    $failingCache = $this->createFailingCache($originalException);
    $detect = new MobileDetect($failingCache);
    $detect->setUserAgent('Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)');
    try {
        $detect->isMobile();
        $this->fail('Expected MobileDetectException was not thrown');
    } catch (MobileDetectException $e) {
        // Verify exception code
        $this->assertEquals(MobileDetectExceptionCode::IS_MOBILE_ERR, $e->getCode(), 'Cache exception in isMobile() should have IS_MOBILE_ERR code');
        // Verify message contains context
        $this->assertStringContainsString('isMobile()', $e->getMessage());
        $this->assertStringContainsString('Cache problem', $e->getMessage());
        // Verify exception chain
        $previousException = $e->getPrevious();
        $this->assertNotNull($previousException, 'Cache exception should chain the original exception');
        $this->assertInstanceOf(CacheException::class, $previousException);
        $this->assertEquals('Simulated cache failure in get()', $previousException->getMessage());
        // Verify we can trace back to root cause
        $this->assertSame($originalException, $previousException);
    }
}
