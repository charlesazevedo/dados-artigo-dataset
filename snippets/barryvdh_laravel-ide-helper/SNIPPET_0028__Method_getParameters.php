<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0028
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 345-375
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Empty Block, Complex Method, Commented Out Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the parameters and format them correctly
 *
 * @param  \ReflectionMethod $method
 * @return void
 */
public function getParameters($method)
{
    //Loop through the default values for parameters, and make the correct output string
    $params = [];
    $paramsWithDefault = [];
    foreach ($method->getParameters() as $param) {
        $paramStr = $param->isVariadic() ? '...$' . $param->getName() : '$' . $param->getName();
        $params[] = $paramStr;
        if ($param->isOptional() && !$param->isVariadic()) {
            $default = $param->isDefaultValueAvailable() ? $param->getDefaultValue() : null;
            if (is_bool($default)) {
                $default = $default ? 'true' : 'false';
            } elseif (is_array($default)) {
                $default = '[]';
            } elseif (is_null($default)) {
                $default = 'null';
            } elseif (is_int($default)) {
                //$default = $default;
            } elseif (is_resource($default)) {
                //skip to not fail
            } else {
                $default = var_export($default, true);
            }
            $paramStr .= " = {$default}";
        }
        $paramsWithDefault[] = $paramStr;
    }
    $this->params = $params;
    $this->params_with_default = $paramsWithDefault;
}
