<?php
/**
 * vlucas_phpdotenv:SNIPPET_0077
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Dotenv.php
 * Linhas ......: 234-242
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Read and load environment file(s), silently failing if no files can be read.
 *
 * @throws \Dotenv\Exception\InvalidEncodingException|\Dotenv\Exception\InvalidFileException
 *
 * @return array<string, string|null>
 */
public function safeLoad()
{
    try {
        return $this->load();
    } catch (InvalidPathException $e) {
        // suppressing exception
        return [];
    }
}
