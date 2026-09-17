<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0114
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/MethodParameterFactory.php
 * Linhas ......: 26-100
 * Tipo ........: class
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @internal This class is not part of the BC promise of this library.
 */
final class MethodParameterFactory
{
    /**
     * Formats the given default value to a string-able mixin
     *
     * @param mixed $defaultValue
     */
    public function format($defaultValue): string
    {
        $method = 'format' . ucfirst(gettype($defaultValue));
        if (method_exists($this, $method)) {
            return $this->{$method}($defaultValue);
        }
        return '';
    }
    private function formatDouble(float $defaultValue): string
    {
        return var_export($defaultValue, true);
    }
    /**
     * @param mixed $defaultValue
     */
    private function formatNull($defaultValue): string
    {
        return 'null';
    }
    private function formatInteger(int $defaultValue): string
    {
        return var_export($defaultValue, true);
    }
    private function formatString(string $defaultValue): string
    {
        return var_export($defaultValue, true);
    }
    private function formatBoolean(bool $defaultValue): string
    {
        return var_export($defaultValue, true);
    }
    /**
     * @param array<(array<mixed>|int|float|bool|string|object|null)> $defaultValue
     */
    private function formatArray(array $defaultValue): string
    {
        $formatedValue = '[';
        foreach ($defaultValue as $key => $value) {
            $method = 'format' . ucfirst(gettype($value));
            if (!method_exists($this, $method)) {
                continue;
            }
            $formatedValue .= $this->{$method}($value);
            if ($key === array_key_last($defaultValue)) {
                continue;
            }
            $formatedValue .= ',';
        }
        return $formatedValue . ']';
    }
    private function formatObject(object $defaultValue): string
    {
        return 'new ' . get_class($defaultValue) . '()';
    }
}
