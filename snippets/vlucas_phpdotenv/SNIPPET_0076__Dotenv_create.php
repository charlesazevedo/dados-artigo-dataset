<?php
/**
 * vlucas_phpdotenv:SNIPPET_0076
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Dotenv.php
 * Linhas ......: 83-100
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Create a new dotenv instance.
 *
 * @param \Dotenv\Repository\RepositoryInterface $repository
 * @param string|string[]                        $paths
 * @param string|string[]|null                   $names
 * @param bool                                   $shortCircuit
 * @param string|null                            $fileEncoding
 *
 * @return \Dotenv\Dotenv
 */
public static function create(RepositoryInterface $repository, $paths, $names = null, bool $shortCircuit = true, ?string $fileEncoding = null)
{
    $builder = $names === null ? StoreBuilder::createWithDefaultName() : StoreBuilder::createWithNoNames();
    foreach ((array) $paths as $path) {
        $builder = $builder->addPath($path);
    }
    foreach ((array) $names as $name) {
        $builder = $builder->addName($name);
    }
    if ($shortCircuit) {
        $builder = $builder->shortCircuit();
    }
    return new self($builder->fileEncoding($fileEncoding)->make(), new Parser(), new Loader(), $repository);
}
