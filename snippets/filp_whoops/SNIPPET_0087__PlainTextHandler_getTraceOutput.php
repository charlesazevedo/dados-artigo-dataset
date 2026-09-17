<?php
/**
 * filp_whoops:SNIPPET_0087
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 279-314
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Null Safety, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the exception trace as plain text.
 * @return string
 */
private function getTraceOutput()
{
    if (!$this->addTraceToOutput()) {
        return '';
    }
    $inspector = $this->getInspector();
    $frames = $inspector->getFrames($this->getRun()->getFrameFilters());
    $response = "\nStack trace:";
    $line = 1;
    foreach ($frames as $frame) {
        /** @var Frame $frame */
        $class = $frame->getClass();
        $template = "\n%3d. %s->%s() %s:%d%s";
        if (!$class) {
            // Remove method arrow (->) from output.
            $template = "\n%3d. %s%s() %s:%d%s";
        }
        $response .= sprintf($template, $line, $class, $frame->getFunction(), $frame->getFile(), $frame->getLine(), $this->getFrameArgsOutput($frame, $line));
        $line++;
    }
    return $response;
}
