<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0020
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 122-146
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test that isTablet() cache exception includes IS_TABLET_ERR code and chains the original exception.
 */
public function testIsTabletCacheExceptionHasProperCodeAndChain(): void
{
    $originalException = new CacheException('Redis connection timeout');
    $failingCache = $this->createFailingCache($originalException);
    $detect = new MobileDetect($failingCache);
    $detect->setUserAgent('Mozilla/5.0 (iPad; CPU OS 15_0 like Mac OS X)');
    try {
        $detect->isTablet();
        $this->fail('Expected MobileDetectException was not thrown');
    } catch (MobileDetectException $e) {
        $this->assertEquals(MobileDetectExceptionCode::IS_TABLET_ERR, $e->getCode(), 'Cache exception in isTablet() should have IS_TABLET_ERR code');
        $this->assertStringContainsString('isTablet()', $e->getMessage());
        $previousException = $e->getPrevious();
        $this->assertNotNull($previousException);
        $this->assertEquals('Redis connection timeout', $previousException->getMessage());
    }
}
