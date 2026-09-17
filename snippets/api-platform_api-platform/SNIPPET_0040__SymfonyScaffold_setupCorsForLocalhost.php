<?php
/**
 * api-platform_api-platform:SNIPPET_0040
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 142-154
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function setupCorsForLocalhost(string $apiDir): void
{
    if (!self::composerHasRequirement($apiDir, 'nelmio/cors-bundle')) {
        $this->io->writeln('<info>Requiring nelmio/cors-bundle</info>');
        $this->runner->run(['composer', 'require', 'nelmio/cors-bundle'], $apiDir);
    }
    $envFile = $apiDir . '/.env';
    if (!is_file($envFile)) {
        throw new RuntimeException(sprintf('Could not find %s.', $envFile));
    }
    FileWriter::write($envFile, NextPwaScaffold::patchCorsAllowOriginEnv((string) file_get_contents($envFile)));
}
