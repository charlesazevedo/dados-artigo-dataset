<?php
/**
 * api-platform_api-platform:SNIPPET_0012
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 122-171
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Poor Naming, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function resolveOptions(SymfonyStyle $io, InputInterface $input, string $framework): ScaffoldOptions
{
    $withDocker = false;
    $withPwa = false;
    if (self::FRAMEWORK_SYMFONY === $framework) {
        $dockerOption = $input->getOption('with-docker');
        $withDocker = null !== $dockerOption ? (bool) $dockerOption : (bool) $io->askQuestion(new ConfirmationQuestion('Use Docker?', true));
        $pwaOption = $input->getOption('with-pwa');
        if (null !== $pwaOption) {
            $withPwa = (bool) $pwaOption;
        } else {
            $missing = $this->missingBinaries(['node', 'npx', 'pnpm']);
            if ([] !== $missing) {
                $io->note(sprintf('Skipping PWA prompt: %s not found in PATH.', implode(', ', $missing)));
            } else {
                $withPwa = (bool) $io->askQuestion(new ConfirmationQuestion('Include Next.js PWA?', false));
            }
        }
    } else {
        if (true === $input->getOption('with-docker')) {
            throw new InvalidArgumentException('--with-docker is not supported with Laravel.');
        }
        if (true === $input->getOption('with-pwa')) {
            throw new InvalidArgumentException('--with-pwa is not supported with Laravel.');
        }
    }
    $withAdmin = $this->resolveWithAdmin($io, $input);
    $formats = $this->resolveMulti($io, $input, 'format', self::FORMATS, self::FORMATS, 'API formats');
    $docs = $this->resolveMulti($io, $input, 'docs', self::DOCS, self::DOCS, 'API documentation', allowEmpty: true);
    // Agent instruction files are written by default (like create-next-app);
    // --no-with-agents opts out. No interactive prompt: the files are tiny and
    // always beneficial, so prompting would only add friction.
    $withAgents = (bool) ($input->getOption('with-agents') ?? true);
    return new ScaffoldOptions(withPwa: $withPwa, withDocker: $withDocker, formats: $formats, docs: $docs, withAdmin: $withAdmin, withAgents: $withAgents);
}
