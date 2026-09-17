<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0014
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 425-436
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Magically call the JWT instance.
 *
 * @param  string  $method
 * @param  array  $parameters
 * @return mixed
 *
 * @throws \BadMethodCallException
 */
public function __call($method, $parameters)
{
    if (method_exists($this->jwt, $method)) {
        return call_user_func_array([$this->jwt, $method], $parameters);
    }
    if (static::hasMacro($method)) {
        return $this->macroCall($method, $parameters);
    }
    throw new BadMethodCallException("Method [{$method}] does not exist.");
}
