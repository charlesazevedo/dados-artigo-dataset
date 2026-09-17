<?php
/**
 * filp_whoops:SNIPPET_0102
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 510-530
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the editor href for a given file and line, if available.
 *
 * @param string $filePath
 * @param int    $line
 *
 * @throws InvalidArgumentException If editor resolver does not return a string
 *
 * @return string|bool
 */
public function getEditorHref($filePath, $line)
{
    $editor = $this->getEditor($filePath, $line);
    if (empty($editor)) {
        return false;
    }
    // Check that the editor is a string, and replace the
    // %line and %file placeholders:
    if (!isset($editor['url']) || !is_string($editor['url'])) {
        throw new UnexpectedValueException(__METHOD__ . " should always resolve to a string or a valid editor array; got something else instead.");
    }
    $editor['url'] = str_replace("%line", rawurlencode($line), $editor['url']);
    $editor['url'] = str_replace("%file", rawurlencode($filePath), $editor['url']);
    return $editor['url'];
}
