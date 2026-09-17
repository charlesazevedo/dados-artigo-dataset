<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0036
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Payload.php
 * Linhas ......: 100-113
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the payload.
 *
 * @param  mixed  $claim
 * @return mixed
 */
public function get($claim = null)
{
    $claim = value($claim);
    if ($claim !== null) {
        if (is_array($claim)) {
            return array_map([$this, 'get'], $claim);
        }
        return Arr::get($this->toArray(), $claim);
    }
    return $this->toArray();
}
