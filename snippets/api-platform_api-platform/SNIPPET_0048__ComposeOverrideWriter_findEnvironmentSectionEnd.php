<?php
/**
 * api-platform_api-platform:SNIPPET_0048
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ComposeOverrideWriter.php
 * Linhas ......: 82-106
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the 0-based index of the first line AFTER `services.php.environment`
 * (i.e. the row where a sibling key like `volumes:` or end-of-file begins).
 *
 * @param list<string> $lines
 */
private function findEnvironmentSectionEnd(array $lines): ?int
{
    $servicesAt = $this->findKey($lines, 0, count($lines), '', 'services');
    if (null === $servicesAt) {
        return null;
    }
    $servicesEnd = $this->findSectionEnd($lines, $servicesAt + 1, 0);
    foreach (self::PHP_SERVICE_CANDIDATES as $service) {
        $phpAt = $this->findKey($lines, $servicesAt + 1, $servicesEnd, '  ', $service);
        if (null === $phpAt) {
            continue;
        }
        $phpEnd = $this->findSectionEnd($lines, $phpAt + 1, 2);
        $envAt = $this->findKey($lines, $phpAt + 1, $phpEnd, '    ', 'environment');
        if (null === $envAt) {
            continue;
        }
        return $this->findSectionEnd($lines, $envAt + 1, 4);
    }
    return null;
}
