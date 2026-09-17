<?php
/**
 * filp_whoops:SNIPPET_0049
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/FrameCollection.php
 * Linhas ......: 202-218
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Type Inconsistency, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Gets the innermost part of stack trace that is not the same as that of outer exception
 *
 * @param  FrameCollection $parentFrames Outer exception frames to compare tail against
 * @return Frame[]
 */
public function topDiff(FrameCollection $parentFrames)
{
    $diff = $this->frames;
    $parentFrames = $parentFrames->getArray();
    $p = count($parentFrames) - 1;
    for ($i = count($diff) - 1; $i >= 0 && $p >= 0; $i--) {
        /** @var Frame $tailFrame */
        $tailFrame = $diff[$i];
        if ($tailFrame->equals($parentFrames[$p])) {
            unset($diff[$i]);
        }
        $p--;
    }
    return $diff;
}
