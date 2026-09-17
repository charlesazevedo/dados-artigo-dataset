<?php
/**
 * filp_whoops:SNIPPET_0101
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 487-498
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the editor to use to open referenced files.
 *
 * Pass either the name of a configured editor, or a closure that directly
 * resolves an editor string.
 *
 * @example
 *   $run->setEditor(function($file, $line) { return "file:///{$file}"; });
 * @example
 *   $run->setEditor('sublime');
 *
 * @param string|callable $editor
 *
 * @throws InvalidArgumentException If invalid argument identifier provided
 *
 * @return static
 */
public function setEditor($editor)
{
    if (!is_callable($editor) && !isset($this->editors[$editor])) {
        throw new InvalidArgumentException("Unknown editor identifier: {$editor}. Known editors:" . implode(",", array_keys($this->editors)));
    }
    $this->editor = $editor;
    return $this;
}
