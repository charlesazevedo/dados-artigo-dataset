<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0082
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Validators/Validator.php
 * Linhas ......: 18-46
 * Tipo ........: class
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract class Validator implements ValidatorContract
{
    use RefreshFlow;
    /**
     * Helper function to return a boolean.
     *
     * @param  array  $value
     * @return bool
     */
    public function isValid($value)
    {
        try {
            $this->check($value);
        } catch (JWTException $e) {
            return false;
        }
        return true;
    }
    /**
     * Run the validation.
     *
     * @param  array  $value
     * @return void
     */
    abstract public function check($value);
}
