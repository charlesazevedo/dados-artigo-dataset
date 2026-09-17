<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0010
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWTGuard.php
 * Linhas ......: 334-337
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the current request instance.
 *
 * @return \Illuminate\Http\Request
 */
public function getRequest()
{
    return $this->request ?: Request::createFromGlobals();
}
