<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0028
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/JWT.php
 * Linhas ......: 250-255
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the claims associated with a given subject.
 *
 * @param  \Tymon\JWTAuth\Contracts\JWTSubject  $subject
 * @return array
 */
protected function getClaimsForSubject(JWTSubject $subject)
{
    return array_merge(['sub' => $subject->getJWTIdentifier()], $this->lockSubject ? ['prv' => $this->hashSubjectModel($subject)] : []);
}
