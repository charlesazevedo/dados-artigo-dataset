<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0037
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Payload.php
 * Linhas ......: 273-284
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Magically get a claim value.
 *
 * @param  string  $method
 * @param  array  $parameters
 * @return mixed
 *
 * @throws \BadMethodCallException
 */
public function __call($method, $parameters)
{
    if (preg_match('/get(.+)\b/i', $method, $matches)) {
        foreach ($this->claims as $claim) {
            if (get_class($claim) === 'Tymon\JWTAuth\Claims\\' . $matches[1]) {
                return $claim->getValue();
            }
        }
    }
    throw new BadMethodCallException(sprintf('The claim [%s] does not exist on the payload.', Str::after($method, 'get')));
}
