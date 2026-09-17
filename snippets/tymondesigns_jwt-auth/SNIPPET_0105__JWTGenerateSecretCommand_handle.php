<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0105
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Console/JWTGenerateSecretCommand.php
 * Linhas ......: 41-79
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Execute the console command.
 *
 * @return void
 */
public function handle()
{
    $key = Str::random(64);
    if ($this->option('show')) {
        $this->comment($key);
        return;
    }
    if (file_exists($path = $this->envPath()) === false) {
        return $this->displayKey($key);
    }
    if (Str::contains(file_get_contents($path), 'JWT_SECRET') === false) {
        // create new entry
        file_put_contents($path, PHP_EOL . "JWT_SECRET={$key}" . PHP_EOL, FILE_APPEND);
    } else {
        if ($this->option('always-no')) {
            $this->comment('Secret key already exists. Skipping...');
            return;
        }
        if ($this->isConfirmed() === false) {
            $this->comment('Phew... No changes were made to your secret key.');
            return;
        }
        // update existing entry
        file_put_contents($path, str_replace('JWT_SECRET=' . $this->laravel['config']['jwt.secret'], 'JWT_SECRET=' . $key, file_get_contents($path)));
    }
    $this->displayKey($key);
}
