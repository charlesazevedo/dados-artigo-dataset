<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0107
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Console/JWTGenerateSecretCommand.php
 * Linhas ......: 111-123
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the .env file path.
 *
 * @return string
 */
protected function envPath()
{
    if (method_exists($this->laravel, 'environmentFilePath')) {
        return $this->laravel->environmentFilePath();
    }
    // check if laravel version Less than 5.4.17
    if (version_compare($this->laravel->version(), '5.4.17', '<')) {
        return $this->laravel->basePath() . DIRECTORY_SEPARATOR . '.env';
    }
    return $this->laravel->basePath('.env');
}
