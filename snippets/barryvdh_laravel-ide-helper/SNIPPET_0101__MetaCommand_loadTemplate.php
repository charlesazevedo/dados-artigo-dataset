<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0101
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/MetaCommand.php
 * Linhas ......: 328-346
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return Collection
 */
protected function loadTemplate($name)
{
    if (!isset($this->templateCache[$name])) {
        $file = __DIR__ . '/../../php-templates/' . basename($name) . '.php';
        try {
            $value = $this->files->requireOnce($file) ?: [];
        } catch (\Throwable $e) {
            $value = [];
            $this->warn('Cannot load template for ' . $name . ': ' . $e->getMessage());
        }
        if (!$value instanceof Collection) {
            $value = collect($value);
        }
        $this->templateCache[$name] = $value;
    }
    return $this->templateCache[$name];
}
