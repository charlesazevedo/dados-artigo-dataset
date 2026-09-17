<?php
/**
 * filp_whoops:SNIPPET_0048
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/FrameCollection.php
 * Linhas ......: 53-70
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Type Inconsistency, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Map the collection of frames
 *
 * @param  callable        $callable
 * @return FrameCollection
 */
public function map($callable)
{
    // Contain the map within a higher-order callable
    // that enforces type-correctness for the $callable
    $this->frames = array_map(function ($frame) use ($callable) {
        $frame = call_user_func($callable, $frame);
        if (!$frame instanceof Frame) {
            throw new UnexpectedValueException("Callable to " . __CLASS__ . "::map must return a Frame object");
        }
        return $frame;
    }, $this->frames);
    return $this;
}
