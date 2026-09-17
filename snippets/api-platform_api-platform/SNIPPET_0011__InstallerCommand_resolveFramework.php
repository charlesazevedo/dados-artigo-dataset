<?php
/**
 * api-platform_api-platform:SNIPPET_0011
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 106-120
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function resolveFramework(SymfonyStyle $io, InputInterface $input): string
{
    $framework = $input->getOption('framework');
    if (\is_string($framework) && '' !== $framework) {
        if (!\in_array($framework, [self::FRAMEWORK_SYMFONY, self::FRAMEWORK_LARAVEL], true)) {
            throw new InvalidArgumentException(sprintf('Unsupported framework "%s" (must be symfony or laravel).', $framework));
        }
        return $framework;
    }
    $question = new ChoiceQuestion('Framework', [self::FRAMEWORK_SYMFONY, self::FRAMEWORK_LARAVEL], self::FRAMEWORK_SYMFONY);
    return (string) $io->askQuestion($question);
}
