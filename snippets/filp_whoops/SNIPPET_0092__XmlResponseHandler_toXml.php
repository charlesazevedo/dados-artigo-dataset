<?php
/**
 * filp_whoops:SNIPPET_0092
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/XmlResponseHandler.php
 * Linhas ......: 100-107
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * The main function for converting to an XML document.
 *
 * @param  array|\Traversable $data
 * @return string            XML
 */
private static function toXml($data)
{
    assert(is_array($data) || $data instanceof Traversable);
    $node = simplexml_load_string("<?xml version='1.0' encoding='utf-8'?><root />");
    return self::addDataToNode($node, $data)->asXML();
}
