<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0023
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/ExampleFinder.php
 * Linhas ......: 103-128
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Attempts to find the requested example file and returns its contents or null if no file was found.
 *
 * This method will try several methods in search of the given example file, the first one it encounters is
 * returned:
 *
 * 1. Iterates through all examples folders for the given filename
 * 2. Checks the source folder for the given filename
 * 3. Checks the 'examples' folder in the current working directory for examples
 * 4. Checks the path relative to the current working directory for the given filename
 *
 * @return string[] all lines of the example file
 */
private function getExampleFileContents(string $filename): ?array
{
    $normalizedPath = null;
    foreach ($this->exampleDirectories as $directory) {
        $exampleFileFromConfig = $this->constructExamplePath($directory, $filename);
        if (is_readable($exampleFileFromConfig)) {
            $normalizedPath = $exampleFileFromConfig;
            break;
        }
    }
    if ($normalizedPath === null) {
        if (is_readable($this->getExamplePathFromSource($filename))) {
            $normalizedPath = $this->getExamplePathFromSource($filename);
        } elseif (is_readable($this->getExamplePathFromExampleDirectory($filename))) {
            $normalizedPath = $this->getExamplePathFromExampleDirectory($filename);
        } elseif (is_readable($filename)) {
            $normalizedPath = $filename;
        }
    }
    $lines = $normalizedPath !== null && is_readable($normalizedPath) ? file($normalizedPath) : false;
    return $lines !== false ? $lines : null;
}
