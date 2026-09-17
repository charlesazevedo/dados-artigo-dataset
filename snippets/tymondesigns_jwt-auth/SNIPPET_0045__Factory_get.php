<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0045
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Claims/Factory.php
 * Linhas ......: 74-85
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the instance of the claim when passing the name and value.
 *
 * @param  string  $name
 * @param  mixed  $value
 * @return \Tymon\JWTAuth\Claims\Claim
 */
public function get($name, $value)
{
    if ($this->has($name)) {
        $claim = new $this->classMap[$name]($value);
        return method_exists($claim, 'setLeeway') ? $claim->setLeeway($this->leeway) : $claim;
    }
    return new Custom($name, $value);
}
