<?php
/**
 * api-platform_api-platform:SNIPPET_0008
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 54-81
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function execute(InputInterface $input, OutputInterface $output): int
{
    $io = new SymfonyStyle($input, $output);
    $io->title('API Platform installer');
    try {
        $name = $this->resolveProjectName($io, $input);
        $framework = $this->resolveFramework($io, $input);
        $opts = $this->resolveOptions($io, $input, $framework);
    } catch (InvalidArgumentException $e) {
        $io->error($e->getMessage());
        return Command::INVALID;
    }
    $projectDir = (getcwd() ?: '.') . \DIRECTORY_SEPARATOR . $name;
    if (file_exists($projectDir)) {
        $io->error(sprintf('Directory %s already exists.', $projectDir));
        return Command::INVALID;
    }
    $io->section(sprintf('Creating %s project "%s"', $framework, $name));
    return self::FRAMEWORK_SYMFONY === $framework ? (new SymfonyScaffold($io))->run($projectDir, $name, $opts) : (new LaravelScaffold($io))->run($projectDir, $name, $opts);
}
