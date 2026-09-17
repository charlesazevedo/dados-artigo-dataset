<?php
/**
 * serbanghita_Mobile-Detect:SNIPPET_0035
 *
 * Repositório .: serbanghita/Mobile-Detect
 * Arquivo .....: src/MobileDetect.php
 * Linhas ......: 1328-1342
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Method gets the mobile detection rules.
 * This method is used for the magic methods $detect->is*().
 * Retrieve the current set of rules.
 *
 * @return array
 */
public function getRules(): array
{
    static $rulesByClass = [];
    $class = static::class;
    if (!isset($rulesByClass[$class])) {
        $rulesByClass[$class] = array_merge(static::$browsers, static::$operatingSystems, static::$phoneDevices, static::$tabletDevices);
    }
    return $rulesByClass[$class];
}
