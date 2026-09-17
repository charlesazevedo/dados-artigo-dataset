<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0110
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/MethodFactory.php
 * Linhas ......: 74-81
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function createReturnType(MethodTagValueNode $tagValue, Context $context): Type
{
    if ($tagValue->returnType === null) {
        return new Void_();
    }
    return $this->typeResolver->createType($tagValue->returnType, $context);
}
