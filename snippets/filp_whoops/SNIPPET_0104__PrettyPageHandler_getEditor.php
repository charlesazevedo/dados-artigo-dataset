<?php
/**
 * filp_whoops:SNIPPET_0104
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 563-601
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Long Line, Unnecessary Else, Complex Method
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Determines both the editor and if ajax should be used.
 *
 * @param string $filePath
 * @param int    $line
 *
 * @return array
 */
protected function getEditor($filePath, $line)
{
    if (!$this->editor || !is_string($this->editor) && !is_callable($this->editor)) {
        return [];
    }
    if (is_string($this->editor) && isset($this->editors[$this->editor]) && !is_callable($this->editors[$this->editor])) {
        return ['ajax' => false, 'url' => $this->editors[$this->editor]];
    }
    if (is_callable($this->editor) || isset($this->editors[$this->editor]) && is_callable($this->editors[$this->editor])) {
        if (is_callable($this->editor)) {
            $callback = call_user_func($this->editor, $filePath, $line);
        } else {
            $callback = call_user_func($this->editors[$this->editor], $filePath, $line);
        }
        if (empty($callback)) {
            return [];
        }
        if (is_string($callback)) {
            return ['ajax' => false, 'url' => $callback];
        }
        return ['ajax' => isset($callback['ajax']) ? $callback['ajax'] : false, 'url' => isset($callback['url']) ? $callback['url'] : $callback];
    }
    return [];
}
