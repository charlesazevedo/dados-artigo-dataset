<?php
/**
 * api-platform_api-platform:SNIPPET_0013
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 173-192
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function resolveWithAdmin(SymfonyStyle $io, InputInterface $input): bool
{
    $option = $input->getOption('with-admin');
    if (null !== $option) {
        return (bool) $option;
    }
    if (!$input->isInteractive()) {
        return false;
    }
    $missing = $this->missingBinaries(['node', 'npm']);
    if ([] !== $missing) {
        $io->note(sprintf('Skipping admin prompt: %s not found in PATH.', implode(', ', $missing)));
        return false;
    }
    return (bool) $io->askQuestion(new ConfirmationQuestion('Include React-admin SPA?', false));
}
