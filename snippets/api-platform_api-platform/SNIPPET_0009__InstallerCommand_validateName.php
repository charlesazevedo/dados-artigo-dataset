<?php
/**
 * api-platform_api-platform:SNIPPET_0009
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 83-90
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Long Line, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function validateName(string $name): string
{
    if (!preg_match(self::NAME_PATTERN, $name)) {
        throw new InvalidArgumentException('Project name must start with a letter or digit and contain only letters, digits, hyphens, dots, or underscores.');
    }
    return $name;
}
