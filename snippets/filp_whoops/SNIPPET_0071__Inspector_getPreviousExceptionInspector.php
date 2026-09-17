<?php
/**
 * filp_whoops:SNIPPET_0071
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 143-154
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Null Safety, Type Inconsistency, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns an Inspector for a previous Exception, if any.
 * @todo   Clean this up a bit, cache stuff a bit better.
 * @return Inspector
 */
public function getPreviousExceptionInspector()
{
    if ($this->previousExceptionInspector === null) {
        $previousException = $this->exception->getPrevious();
        if ($previousException) {
            $this->previousExceptionInspector = $this->inspectorFactory->create($previousException);
        }
    }
    return $this->previousExceptionInspector;
}
