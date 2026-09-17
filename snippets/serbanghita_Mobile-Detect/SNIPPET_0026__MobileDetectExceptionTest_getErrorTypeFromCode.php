<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0026
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: tests/MobileDetectExceptionTest.php
 * Linhas ......: 321-330
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Map exception code to a human-readable error type.
 */
private function getErrorTypeFromCode(int $code): string
{
    return match ($code) {
        MobileDetectExceptionCode::INVALID_USER_AGENT_ERR => 'invalid_user_agent',
        MobileDetectExceptionCode::IS_MOBILE_ERR => 'cache_error_mobile',
        MobileDetectExceptionCode::IS_TABLET_ERR => 'cache_error_tablet',
        MobileDetectExceptionCode::IS_MAGIC_ERR => 'cache_error_magic',
        default => 'unknown_error',
    };
}
