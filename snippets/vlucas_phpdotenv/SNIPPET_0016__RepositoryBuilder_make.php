<?php
/**
 * vlucas_phpdotenv:SNIPPET_0016
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/RepositoryBuilder.php
 * Linhas ......: 257-271
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates a new repository instance.
 *
 * @return \Dotenv\Repository\RepositoryInterface
 */
public function make()
{
    $reader = new MultiReader($this->readers);
    $writer = new MultiWriter($this->writers);
    if ($this->immutable) {
        $writer = new ImmutableWriter($writer, $reader);
    }
    if ($this->allowList !== null) {
        $writer = new GuardedWriter($writer, $this->allowList);
    }
    return new AdapterRepository($reader, $writer);
}
