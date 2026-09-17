<?php
/**
 * vlucas_phpdotenv:SNIPPET_0018
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/PutenvAdapter.php
 * Linhas ......: 28-36
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a new instance of the adapter, if it is available.
 *
 * @return \PhpOption\Option<\Dotenv\Repository\Adapter\AdapterInterface>
 */
public static function create()
{
    if (self::isSupported()) {
        /** @var \PhpOption\Option<AdapterInterface> */
        return Some::create(new self());
    }
    return None::create();
}
