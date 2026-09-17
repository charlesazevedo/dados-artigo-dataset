<?php
/**
 * api-platform_api-platform:SNIPPET_0060
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelScaffold.php
 * Linhas ......: 35-91
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Long Line, Other, Poor Naming, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function run(string $projectDir, string $projectName, ScaffoldOptions $opts): int
{
    $finder = new ExecutableFinder();
    $missing = array_values(array_filter(['composer', 'php', 'npm'], static fn(string $b): bool => null === $finder->find($b)));
    if ([] !== $missing) {
        throw new RuntimeException(sprintf('Missing required binaries in PATH: %s.', implode(', ', $missing)));
    }
    $parentDir = \dirname($projectDir);
    if (null !== $finder->find('laravel')) {
        $this->io->writeln('<info>Using Laravel installer</info>');
        $this->runner->run(['laravel', 'new', $projectName, '--pest', '--no-interaction'], $parentDir);
    } else {
        $this->io->writeln('<info>Laravel installer not found, using composer create-project</info>');
        $this->runner->run(['composer', 'create-project', 'laravel/laravel', $projectName, '--prefer-dist', '--no-progress', '--no-interaction'], $parentDir);
    }
    $this->io->writeln('<info>Requiring api-platform/laravel</info>');
    $this->runner->run(['composer', 'require', 'api-platform/laravel'], $projectDir);
    $this->io->writeln('<info>Running api-platform:install</info>');
    $this->runner->run(['php', 'artisan', 'api-platform:install'], $projectDir);
    $this->io->writeln('<info>Configuring API Platform</info>');
    $configPath = $projectDir . '/config/api-platform.php';
    $patched = $this->patcher->patch((string) file_get_contents($configPath), $opts->formats, $opts->docs);
    FileWriter::write($configPath, $patched);
    $this->patchAppUrl($projectDir);
    $this->setupWelcomePage($projectDir);
    if ($opts->withAdmin) {
        (new LaravelAdminScaffold($this->io))->run($projectDir);
    }
    if ($opts->withAgents) {
        (new AgentsScaffold($this->io))->write($projectDir);
    }
    $this->io->success(sprintf('Project created successfully at %s', $projectDir));
    $this->io->writeln('');
    $this->io->writeln('<comment>Next steps:</comment>');
    $this->io->writeln(sprintf('  cd %s', $projectName));
    $this->io->writeln('  npm run dev          # in one terminal');
    $this->io->writeln('  php artisan serve    # in another');
    $this->io->writeln('  open http://localhost:8000');
    if ($opts->withAdmin) {
        $this->io->writeln('  open http://localhost:8000/admin');
    }
    $this->io->writeln('');
    return Command::SUCCESS;
}
