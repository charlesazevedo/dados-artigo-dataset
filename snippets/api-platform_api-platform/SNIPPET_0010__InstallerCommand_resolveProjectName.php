<?php
/**
 * api-platform_api-platform:SNIPPET_0010
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 92-104
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function resolveProjectName(SymfonyStyle $io, InputInterface $input): string
{
    $name = $input->getArgument('name');
    if (\is_string($name) && '' !== $name) {
        return self::validateName($name);
    }
    $question = new Question('Project name', 'my-app');
    $question->setValidator(static fn($v): string => self::validateName((string) $v));
    $question->setMaxAttempts(3);
    return (string) $io->askQuestion($question);
}
