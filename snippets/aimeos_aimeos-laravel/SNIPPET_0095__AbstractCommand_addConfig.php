<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0095
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AbstractCommand.php
 * Linhas ......: 24-35
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the configuration options from the input object to the given context
 *
 * @param \Aimeos\MShop\ContextIface $ctx Context object
 */
protected function addConfig(\Aimeos\MShop\ContextIface $ctx): \Aimeos\MShop\ContextIface
{
    $config = $ctx->config();
    foreach ((array) $this->option('option') as $option) {
        list($name, $value) = explode(':', $option);
        $config->set($name, $value);
    }
    return $ctx;
}
