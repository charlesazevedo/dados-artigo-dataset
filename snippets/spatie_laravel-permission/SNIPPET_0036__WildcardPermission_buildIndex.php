<?php
/**
 * spatie_laravel-permission:SNIPPET_0036
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/WildcardPermission.php
 * Linhas ......: 38-75
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Inefficient Logic
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function buildIndex(array $index, array $parts, string $permission): array
{
    if (empty($parts)) {
        $index[''] = true;
        return $index;
    }
    $part = array_shift($parts);
    if (blank($part)) {
        throw WildcardPermissionNotProperlyFormatted::create($permission);
    }
    if (!Str::contains($part, static::SUBPART_DELIMITER)) {
        $index[$part] = $this->buildIndex($index[$part] ?? [], $parts, $permission);
    }
    $subParts = explode(static::SUBPART_DELIMITER, $part);
    foreach ($subParts as $subPart) {
        if (blank($subPart)) {
            throw WildcardPermissionNotProperlyFormatted::create($permission);
        }
        $index[$subPart] = $this->buildIndex($index[$subPart] ?? [], $parts, $permission);
    }
    return $index;
}
