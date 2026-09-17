<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0016
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 24-41
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test that isMobile() throws exception with INVALID_USER_AGENT_ERR code when no user-agent is set.
 */
public function testIsMobileThrowsExceptionWithCodeWhenNoUserAgent(): void
{
    // Disable auto-init to prevent auto-detection from $_SERVER
    $detect = new MobileDetect(null, ['autoInitOfHttpHeaders' => false]);
    try {
        $detect->isMobile();
        $this->fail('Expected MobileDetectException was not thrown');
    } catch (MobileDetectException $e) {
        $this->assertEquals(MobileDetectExceptionCode::INVALID_USER_AGENT_ERR, $e->getCode(), 'Exception should have INVALID_USER_AGENT_ERR code');
        $this->assertStringContainsString('user-agent', strtolower($e->getMessage()));
        $this->assertNull($e->getPrevious(), 'User-agent validation errors should not have a previous exception');
    }
}
