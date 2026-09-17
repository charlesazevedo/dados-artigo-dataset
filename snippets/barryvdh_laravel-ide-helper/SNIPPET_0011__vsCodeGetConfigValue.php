<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0011
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/configs.php
 * Linhas ......: 30-126
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vsCodeGetConfigValue($value, $key, $configPaths)
{
    $parts = explode('.', $key);
    $toFind = $key;
    $found = null;
    while (count($parts) > 0) {
        array_pop($parts);
        $toFind = implode('.', $parts);
        if ($configPaths->has($toFind)) {
            $found = $toFind;
            break;
        }
    }
    if ($found === null) {
        return null;
    }
    $file = null;
    $line = null;
    if ($found === $key) {
        $file = $configPaths->get($found)[0];
    } else {
        foreach ($configPaths->get($found) as $path) {
            $cachedContents[$path] ??= file_get_contents($path);
            $cachedParsed[$path] ??= token_get_all($cachedContents[$path]);
            $keysToFind = Illuminate\Support\Str::of($key)->replaceFirst($found, '')->ltrim('.')->explode('.');
            if (is_numeric($keysToFind->last())) {
                $index = $keysToFind->pop();
                if ($index !== '0') {
                    return null;
                }
                $key = collect(explode('.', $key));
                $key->pop();
                $key = $key->implode('.');
                $value = [];
            }
            $nextKey = $keysToFind->shift();
            $expectedDepth = 1;
            $depth = 0;
            foreach ($cachedParsed[$path] as $token) {
                if ($token === '[') {
                    $depth++;
                }
                if ($token === ']') {
                    $depth--;
                }
                if (!is_array($token)) {
                    continue;
                }
                $str = trim($token[1], '"\'');
                if ($str === $nextKey && $depth === $expectedDepth && $token[0] === T_CONSTANT_ENCAPSED_STRING) {
                    $nextKey = $keysToFind->shift();
                    $expectedDepth++;
                    if ($nextKey === null) {
                        $file = $path;
                        $line = $token[2];
                        break;
                    }
                }
            }
            if ($file) {
                break;
            }
        }
    }
    return ['name' => $key, 'value' => $value, 'file' => $file === null ? null : str_replace(base_path('/'), '', $file), 'line' => $line];
}
