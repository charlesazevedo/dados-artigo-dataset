<?php
/**
 * api-platform_api-platform:SNIPPET_0039
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 120-140
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function checkRequiredBinaries(ScaffoldOptions $opts): void
{
    $required = ['composer'];
    if ($opts->withDocker) {
        $required[] = 'git';
        $required[] = 'docker';
    }
    if ($opts->withPwa) {
        array_push($required, 'node', 'npx', 'pnpm');
    }
    if ($opts->withAdmin) {
        array_push($required, 'node', 'npm');
    }
    $finder = new ExecutableFinder();
    $required = array_values(array_unique($required));
    $missing = array_values(array_filter($required, static fn(string $b): bool => null === $finder->find($b)));
    if ([] !== $missing) {
        throw new RuntimeException(sprintf('Missing required binaries in PATH: %s.', implode(', ', $missing)));
    }
}
