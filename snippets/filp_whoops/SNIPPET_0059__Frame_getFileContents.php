<?php
/**
 * filp_whoops:SNIPPET_0059
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 109-127
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Empty Block, Type Inconsistency, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the full contents of the file for this frame,
 * if it's known.
 * @return string|null
 */
public function getFileContents()
{
    if ($this->fileContentsCache === null && $filePath = $this->getFile()) {
        // Leave the stage early when 'Unknown' or '[internal]' is passed
        // this would otherwise raise an exception when
        // open_basedir is enabled.
        if ($filePath === "Unknown" || $filePath === '[internal]') {
            return null;
        }
        try {
            $this->fileContentsCache = file_get_contents($filePath);
        } catch (ErrorException $exception) {
            // Internal file paths of PHP extensions cannot be opened
        }
    }
    return $this->fileContentsCache;
}
