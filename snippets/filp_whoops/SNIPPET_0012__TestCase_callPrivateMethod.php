<?php
/**
 * filp_whoops:SNIPPET_0012
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/TestCase.php
 * Linhas ......: 71-81
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  object|string $class_or_object
 * @param  string        $method
 * @param  mixed[]       $args
 * @return mixed
 */
public static function callPrivateMethod($class_or_object, $method, $args = [])
{
    $ref = new \ReflectionMethod($class_or_object, $method);
    // setAccessible does not do anything starting with 8.1, throws starting with 8.5
    if (PHP_VERSION_ID < 80100) {
        $ref->setAccessible(true);
    }
    $object = is_object($class_or_object) ? $class_or_object : null;
    return $ref->invokeArgs($object, $args);
}
