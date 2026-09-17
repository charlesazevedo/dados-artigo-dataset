<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0023
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 220-240
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Test that exception codes are unique and can be used for categorization.
 */
public function testExceptionCodesAreUniqueForCategorization(): void
{
    $codes = ['INVALID_USER_AGENT_ERR' => MobileDetectExceptionCode::INVALID_USER_AGENT_ERR, 'IS_MOBILE_ERR' => MobileDetectExceptionCode::IS_MOBILE_ERR, 'IS_TABLET_ERR' => MobileDetectExceptionCode::IS_TABLET_ERR, 'IS_MAGIC_ERR' => MobileDetectExceptionCode::IS_MAGIC_ERR];
    // Verify all codes are unique
    $this->assertCount(count($codes), array_unique($codes), 'All exception codes should be unique');
    // Verify codes are non-zero (0 is the default exception code)
    foreach ($codes as $name => $code) {
        $this->assertNotEquals(0, $code, "{$name} should not be 0");
    }
}
