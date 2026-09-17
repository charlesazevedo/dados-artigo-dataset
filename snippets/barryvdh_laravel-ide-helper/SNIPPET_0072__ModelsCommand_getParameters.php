<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0072
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1245-1279
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code, Empty Block, Complex Method, Other, Commented Out Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the parameters and format them correctly
 *
 * @param $method
 * @return array
 * @throws \ReflectionException
 */
public function getParameters($method)
{
    //Loop through the default values for parameters, and make the correct output string
    $paramsWithDefault = [];
    /** @var \ReflectionParameter $param */
    foreach ($method->getParameters() as $param) {
        $paramStr = $param->isVariadic() ? '...$' . $param->getName() : '$' . $param->getName();
        if ($paramType = $this->getParamType($method, $param)) {
            $paramStr = $paramType . ' ' . $paramStr;
        }
        if ($param->isOptional() && $param->isDefaultValueAvailable()) {
            $default = $param->getDefaultValue();
            if (is_bool($default)) {
                $default = $default ? 'true' : 'false';
            } elseif (is_array($default)) {
                $default = '[]';
            } elseif (is_null($default)) {
                $default = 'null';
            } elseif (is_int($default) || is_float($default)) {
                //$default = $default;
            } elseif ($default instanceof \UnitEnum) {
                $default = '\\' . get_class($default) . '::' . $default->name;
            } else {
                $default = "'" . trim($default) . "'";
            }
            $paramStr .= " = {$default}";
        }
        $paramsWithDefault[] = $paramStr;
    }
    return $paramsWithDefault;
}
