<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0026
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Context.php
 * Linhas ......: 260-267
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the session token to the context
 *
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @return \Aimeos\MShop\ContextIface Modified context object
 */
protected function addToken(\Aimeos\MShop\ContextIface $context): \Aimeos\MShop\ContextIface
{
    if (($token = Session::get('token')) === null) {
        Session::put('token', $token = Session::getId());
    }
    return $context->setToken($token);
}
