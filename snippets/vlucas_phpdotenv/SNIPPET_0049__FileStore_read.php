<?php
/**
 * vlucas_phpdotenv:SNIPPET_0049
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Store/FileStore.php
 * Linhas ......: 56-71
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Read the content of the environment file(s).
 *
 * @throws \Dotenv\Exception\InvalidEncodingException|\Dotenv\Exception\InvalidPathException
 *
 * @return string
 */
public function read()
{
    if ($this->filePaths === []) {
        throw new InvalidPathException('At least one environment file path must be provided.');
    }
    $contents = Reader::read($this->filePaths, $this->shortCircuit, $this->fileEncoding);
    if (\count($contents) > 0) {
        return \implode("\n", $contents);
    }
    throw new InvalidPathException(\sprintf('Unable to read any of the environment file(s) at [%s].', \implode(', ', $this->filePaths)));
}
