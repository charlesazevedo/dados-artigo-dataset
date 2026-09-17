<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0060
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 512-543
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function applyNullability(?string $type, bool $isNullable): ?string
{
    if (!$type) {
        return null;
    }
    $nullString = null;
    // Find instance of:
    // A) start of string or non-word character (like space or pipe) followed by 'null|'
    // B) '|null' followed by end of string or non-word character (like space or pipe)
    // This will find 'or null' instances at the beginning, middle or end of a type string,
    // but will exclude solo/pure null instances and null being part of a type's name (e.g. class 'Benull').
    if (preg_match('/(?:(?:^|\W)(null\|))|(\|null(?:$|\W))/', $type, $matches) === 1) {
        $nullString = array_pop($matches);
    }
    // Return the current type string if:
    // A) the type can be null and the type contains a null instance
    // B) the type can not be null and the type does not contain a null instance
    if (!($isNullable xor $nullString)) {
        return $type;
    }
    if ($isNullable) {
        $type = $this->wrapIntersectionType($type) . '|null';
    } else {
        $type = str_replace($nullString, '', $type);
    }
    return $type;
}
