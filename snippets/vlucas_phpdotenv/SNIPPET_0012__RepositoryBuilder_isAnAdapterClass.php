<?php
/**
 * vlucas_phpdotenv:SNIPPET_0012
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/RepositoryBuilder.php
 * Linhas ......: 120-127
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the given name if of an adapterclass.
 *
 * @param string $name
 *
 * @return bool
 */
private static function isAnAdapterClass(string $name)
{
    if (!\class_exists($name)) {
        return false;
    }
    return (new ReflectionClass($name))->implementsInterface(AdapterInterface::class);
}
