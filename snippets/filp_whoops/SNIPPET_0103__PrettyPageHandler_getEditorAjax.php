<?php
/**
 * filp_whoops:SNIPPET_0103
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 542-553
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determine if the editor link should act as an Ajax request.
 *
 * @param string $filePath
 * @param int    $line
 *
 * @throws UnexpectedValueException If editor resolver does not return a boolean
 *
 * @return bool
 */
public function getEditorAjax($filePath, $line)
{
    $editor = $this->getEditor($filePath, $line);
    // Check that the ajax is a bool
    if (!isset($editor['ajax']) || !is_bool($editor['ajax'])) {
        throw new UnexpectedValueException(__METHOD__ . " should always resolve to a bool; got something else instead.");
    }
    return $editor['ajax'];
}
