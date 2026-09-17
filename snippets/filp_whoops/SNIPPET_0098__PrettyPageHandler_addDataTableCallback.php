<?php
/**
 * filp_whoops:SNIPPET_0098
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 382-401
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Other, Long Line, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Lazily adds an entry to the list of tables displayed in the table.
 *
 * The supplied callback argument will be called when the error is
 * rendered, it should produce a simple associative array. Any nested
 * arrays will be flattened with `print_r`.
 *
 * @param string   $label
 * @param callable $callback Callable returning an associative array
 *
 * @throws InvalidArgumentException If $callback is not callable
 *
 * @return static
 */
public function addDataTableCallback(
    $label,
    /* callable */
    $callback
)
{
    if (!is_callable($callback)) {
        throw new InvalidArgumentException('Expecting callback argument to be callable');
    }
    $this->extraTables[$label] = function (?\Whoops\Inspector\InspectorInterface $inspector = null) use ($callback) {
        try {
            $result = call_user_func($callback, $inspector);
            // Only return the result if it can be iterated over by foreach().
            return is_array($result) || $result instanceof \Traversable ? $result : [];
        } catch (\Exception $e) {
            // Don't allow failure to break the rendering of the original exception.
            return [];
        }
    };
    return $this;
}
