<?php
/**
 * filp_whoops:SNIPPET_0118
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 339-352
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Should Whoops exit with a specific code on the CLI if possible?
 * Whoops will exit with 1 by default, but you can specify something else.
 *
 * @param int $code
 *
 * @return int
 *
 * @throws InvalidArgumentException
 */
public function sendExitCode($code = null)
{
    if (func_num_args() == 0) {
        return $this->sendExitCode;
    }
    if ($code < 0 || 255 <= $code) {
        throw new InvalidArgumentException("Invalid status code '{$code}', must be between 0 and 254");
    }
    return $this->sendExitCode = (int) $code;
}
