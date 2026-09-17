<?php
/**
 * filp_whoops:SNIPPET_0117
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 306-327
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Should Whoops send HTTP error code to the browser if possible?
 * Whoops will by default send HTTP code 500, but you may wish to
 * use 502, 503, or another 5xx family code.
 *
 * @param bool|int $code
 *
 * @return int|false
 *
 * @throws InvalidArgumentException
 */
public function sendHttpCode($code = null)
{
    if (func_num_args() == 0) {
        return $this->sendHttpCode;
    }
    if (!$code) {
        return $this->sendHttpCode = false;
    }
    if ($code === true) {
        $code = 500;
    }
    if ($code < 400 || 600 <= $code) {
        throw new InvalidArgumentException("Invalid status code '{$code}', must be 4xx or 5xx");
    }
    return $this->sendHttpCode = $code;
}
