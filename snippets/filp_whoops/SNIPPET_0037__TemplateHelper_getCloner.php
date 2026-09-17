<?php
/**
 * filp_whoops:SNIPPET_0037
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/TemplateHelper.php
 * Linhas ......: 322-328
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the cloner used for dumping variables.
 *
 * @return AbstractCloner
 */
public function getCloner()
{
    if (!$this->cloner) {
        $this->cloner = new VarCloner();
    }
    return $this->cloner;
}
