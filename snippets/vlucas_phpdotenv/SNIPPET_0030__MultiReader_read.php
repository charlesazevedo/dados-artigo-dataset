<?php
/**
 * vlucas_phpdotenv:SNIPPET_0030
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Repository/Adapter/MultiReader.php
 * Linhas ......: 37-47
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Read an environment variable, if it exists.
 *
 * @param non-empty-string $name
 *
 * @return \PhpOption\Option<string>
 */
public function read(string $name)
{
    foreach ($this->readers as $reader) {
        $result = $reader->read($name);
        if ($result->isDefined()) {
            return $result;
        }
    }
    return None::create();
}
