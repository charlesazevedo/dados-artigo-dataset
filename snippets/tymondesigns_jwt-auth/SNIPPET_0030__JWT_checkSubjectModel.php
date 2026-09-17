<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0030
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 274-281
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check if the subject model matches the one saved in the token.
 *
 * @param  string|object  $model
 * @return bool
 */
public function checkSubjectModel($model)
{
    if (($prv = $this->payload()->get('prv')) === null) {
        return true;
    }
    return $this->hashSubjectModel($model) === $prv;
}
