<?php
/**
 * filp_whoops:SNIPPET_0108
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 820-833
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks all values within the given superGlobal array.
 *
 * Blacklisted values will be replaced by a equal length string containing
 * only '*' characters for string values.
 * Non-string values will be replaced with a fixed asterisk count.
 * We intentionally dont rely on $GLOBALS as it depends on the 'auto_globals_jit' php.ini setting.
 *
 * @param array|\ArrayAccess  $superGlobal     One of the superglobal arrays
 * @param string $superGlobalName The name of the superglobal array, e.g. '_GET'
 *
 * @return array $values without sensitive data
 */
private function masked($superGlobal, $superGlobalName)
{
    $blacklisted = $this->blacklist[$superGlobalName];
    $values = $superGlobal;
    foreach ($blacklisted as $key) {
        if (isset($superGlobal[$key])) {
            $values[$key] = str_repeat('*', is_string($superGlobal[$key]) ? strlen($superGlobal[$key]) : 3);
        }
    }
    return $values;
}
