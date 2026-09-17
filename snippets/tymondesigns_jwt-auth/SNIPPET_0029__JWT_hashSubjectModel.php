<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0029
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 263-266
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Hash the subject model and return it.
 *
 * @param  string|object  $model
 * @return string
 */
protected function hashSubjectModel($model)
{
    return sha1(is_object($model) ? get_class($model) : $model);
}
