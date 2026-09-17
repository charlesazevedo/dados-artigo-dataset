<?php
/**
 * filp_whoops:SNIPPET_0034
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 195-214
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Format the args of the given Frame as a human readable html string
 *
 * @param  Frame $frame
 * @return string the rendered html
 */
public function dumpArgs(Frame $frame)
{
    // we support frame args only when the optional dumper is available
    if (!$this->getDumper()) {
        return '';
    }
    $html = '';
    $numFrames = count($frame->getArgs());
    if ($numFrames > 0) {
        $html = '<ol class="linenums">';
        foreach ($frame->getArgs() as $j => $frameArg) {
            $html .= '<li>' . $this->dump($frameArg) . '</li>';
        }
        $html .= '</ol>';
    }
    return $html;
}
