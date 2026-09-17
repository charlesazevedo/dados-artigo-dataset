<?php
/**
 * filp_whoops:SNIPPET_0085
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 233-258
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Mismanaged Resources, Boolean Parameter, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the frame args var_dump.
 * @param  \Whoops\Exception\Frame $frame [description]
 * @param  integer                 $line  [description]
 * @return string
 */
private function getFrameArgsOutput(Frame $frame, $line)
{
    if ($this->addTraceFunctionArgsToOutput() === false || $this->addTraceFunctionArgsToOutput() < $line) {
        return '';
    }
    // Dump the arguments:
    ob_start();
    $this->dump($frame->getArgs());
    if (ob_get_length() > $this->getTraceFunctionArgsOutputLimit()) {
        // The argument var_dump is to big.
        // Discarded to limit memory usage.
        ob_clean();
        return sprintf("\n%sArguments dump length greater than %d Bytes. Discarded.", self::VAR_DUMP_PREFIX, $this->getTraceFunctionArgsOutputLimit());
    }
    return sprintf("\n%s", preg_replace('/^/m', self::VAR_DUMP_PREFIX, ob_get_clean()));
}
