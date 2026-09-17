<?php
/**
 * filp_whoops:SNIPPET_0046
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/Misc.php
 * Linhas ......: 48-59
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Translate ErrorException code into the represented constant.
 *
 * @param int $error_code
 * @return string
 */
public static function translateErrorCode($error_code)
{
    $constants = get_defined_constants(true);
    if (array_key_exists('Core', $constants)) {
        foreach ($constants['Core'] as $constant => $value) {
            if (substr($constant, 0, 2) == 'E_' && $value == $error_code) {
                return $constant;
            }
        }
    }
    return "E_UNKNOWN";
}
