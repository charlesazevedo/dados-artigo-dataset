<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0045
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 334-363
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the real root of a facade
 *
 */
protected function detectRoot(): void
{
    $facade = $this->facade;
    try {
        //If possible, get the facade root
        if (method_exists($facade, 'getFacadeRoot')) {
            $root = get_class($facade::getFacadeRoot());
        } else {
            $root = $facade;
        }
        //If it doesn't exist, skip it
        if (!class_exists($root) && !interface_exists($root)) {
            return;
        }
        $this->root = $root;
        //When the database connection is not set, some classes will be skipped
    } catch (\PDOException $e) {
        $this->error('PDOException: ' . $e->getMessage() . "\nPlease configure your database connection correctly, or use the sqlite memory driver (-M)." . " Skipping {$facade}.");
    } catch (Throwable $e) {
        $this->error('Exception: ' . $e->getMessage() . "\nSkipping {$facade}.");
    }
}
