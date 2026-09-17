<?php
/**
 * filp_whoops:SNIPPET_0060
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 156-167
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns all comments for this frame. Optionally allows
 * a filter to only retrieve comments from a specific
 * context.
 *
 * @param  string  $filter
 * @return array[]
 */
public function getComments($filter = null)
{
    $comments = $this->comments;
    if ($filter !== null) {
        $comments = array_filter($comments, function ($c) use ($filter) {
            return $c['context'] == $filter;
        });
    }
    return $comments;
}
