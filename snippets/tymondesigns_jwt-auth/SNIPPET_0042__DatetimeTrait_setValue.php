<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0042
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/DatetimeTrait.php
 * Linhas ......: 36-47
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Set the claim value, and call a validate method.
 *
 * @param  mixed  $value
 * @return $this
 *
 * @throws \Tymon\JWTAuth\Exceptions\InvalidClaimException
 */
public function setValue($value)
{
    if ($value instanceof DateInterval) {
        $value = Utils::now()->add($value);
    }
    if ($value instanceof DateTimeInterface) {
        $value = $value->getTimestamp();
    }
    return parent::setValue($value);
}
