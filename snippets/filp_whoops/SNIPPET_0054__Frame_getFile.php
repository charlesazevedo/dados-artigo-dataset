<?php
/**
 * filp_whoops:SNIPPET_0054
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 43-70
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Long Line, Type Inconsistency, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  bool        $shortened
 * @return string|null
 */
public function getFile($shortened = false)
{
    if (empty($this->frame['file'])) {
        return null;
    }
    $file = $this->frame['file'];
    // Check if this frame occurred within an eval().
    // @todo: This can be made more reliable by checking if we've entered
    // eval() in a previous trace, but will need some more work on the upper
    // trace collector(s).
    if (preg_match('/^(.*)\((\d+)\) : (?:eval\(\)\'d|assert) code$/', $file, $matches)) {
        $file = $this->frame['file'] = $matches[1];
        $this->frame['line'] = (int) $matches[2];
    }
    if ($shortened && is_string($file)) {
        // Replace the part of the path that all frames have in common, and add 'soft hyphens' for smoother line-breaks.
        $dirname = dirname(dirname(dirname(dirname(dirname(dirname(__DIR__))))));
        if ($dirname !== '/') {
            $file = str_replace($dirname, "&hellip;", $file);
        }
        $file = str_replace("/", "/&shy;", $file);
    }
    return $file;
}
