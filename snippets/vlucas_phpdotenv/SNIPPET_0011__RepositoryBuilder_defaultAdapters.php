<?php
/**
 * vlucas_phpdotenv:SNIPPET_0011
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/RepositoryBuilder.php
 * Linhas ......: 103-111
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Return the array of default adapters.
 *
 * @return \Generator<\Dotenv\Repository\Adapter\AdapterInterface>
 */
private static function defaultAdapters()
{
    foreach (self::DEFAULT_ADAPTERS as $adapter) {
        $instance = $adapter::create();
        if ($instance->isDefined()) {
            yield $instance->get();
        }
    }
}
