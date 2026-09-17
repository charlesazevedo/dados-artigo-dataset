<?php
/**
 * api-platform_api-platform:SNIPPET_0007
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 36-39
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function version(): string
{
    return str_starts_with(self::VERSION, '@') ? 'dev' : self::VERSION;
}
