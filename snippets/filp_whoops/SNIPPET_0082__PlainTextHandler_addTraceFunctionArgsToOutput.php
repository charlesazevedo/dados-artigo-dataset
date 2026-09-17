<?php
/**
 * filp_whoops:SNIPPET_0082
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 144-156
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add error trace function arguments to output.
 * Set to True for all frame args, or integer for the n first frame args.
 * @param  bool|integer|null $addTraceFunctionArgsToOutput
 * @return static|bool|integer
 */
public function addTraceFunctionArgsToOutput($addTraceFunctionArgsToOutput = null)
{
    if (func_num_args() == 0) {
        return $this->addTraceFunctionArgsToOutput;
    }
    if (!is_integer($addTraceFunctionArgsToOutput)) {
        $this->addTraceFunctionArgsToOutput = (bool) $addTraceFunctionArgsToOutput;
    } else {
        $this->addTraceFunctionArgsToOutput = $addTraceFunctionArgsToOutput;
    }
    return $this;
}
