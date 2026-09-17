<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0017
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 46-61
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test that isTablet() throws exception with INVALID_USER_AGENT_ERR code when no user-agent is set.
 */
public function testIsTabletThrowsExceptionWithCodeWhenNoUserAgent(): void
{
    $detect = new MobileDetect(null, ['autoInitOfHttpHeaders' => false]);
    try {
        $detect->isTablet();
        $this->fail('Expected MobileDetectException was not thrown');
    } catch (MobileDetectException $e) {
        $this->assertEquals(MobileDetectExceptionCode::INVALID_USER_AGENT_ERR, $e->getCode(), 'Exception should have INVALID_USER_AGENT_ERR code');
        $this->assertStringContainsString('user-agent', strtolower($e->getMessage()));
    }
}
