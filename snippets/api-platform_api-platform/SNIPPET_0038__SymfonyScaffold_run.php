<?php
/**
 * api-platform_api-platform:SNIPPET_0038
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 43-118
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Complex Method, Static Coupling, Unnecessary Else, Excessive Method Length (EML)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function run(string $projectDir, string $projectName, ScaffoldOptions $opts): int
{
    $this->checkRequiredBinaries($opts);
    $parentDir = \dirname($projectDir);
    $needsSiblingLayout = $opts->withPwa || $opts->withAdmin;
    if ($needsSiblingLayout) {
        $apiDir = $projectDir . '/api';
        $this->fs->mkdir($projectDir);
        $this->io->writeln('<info>Creating Symfony skeleton</info>');
        $this->runner->run(['composer', 'create-project', 'symfony/skeleton', 'api', '--prefer-dist', '--no-progress', '--no-interaction'], $projectDir);
    } else {
        $apiDir = $projectDir;
        $this->io->writeln('<info>Creating Symfony skeleton</info>');
        $this->runner->run(['composer', 'create-project', 'symfony/skeleton', $projectName, '--prefer-dist', '--no-progress', '--no-interaction'], $parentDir);
    }
    if ($opts->withDocker) {
        $this->setupDocker($apiDir);
    }
    $this->io->writeln('<info>Requiring API Platform packages</info>');
    $packages = ['api-platform/symfony', 'api-platform/doctrine-orm', 'symfony/twig-bundle', 'phpstan/phpdoc-parser'];
    foreach ($opts->formats as $f) {
        $packages[] = match ($f) {
            'jsonapi' => 'api-platform/json-api',
            'hal' => 'api-platform/hal',
            default => null,
        };
    }
    $packages = array_values(array_filter($packages));
    $this->runner->run(['composer', 'require', ...$packages], $apiDir);
    $this->io->writeln('<info>Writing API Platform configuration</info>');
    $this->writeApiPlatformConfig($apiDir, $opts);
    $routesDir = $apiDir . '/config/routes';
    $this->fs->mkdir($routesDir);
    $this->fs->copy(Templates::path('routes.yaml'), $routesDir . '/api_platform.yaml', true);
    $resourceDir = $apiDir . '/src/ApiResource';
    $this->fs->mkdir($resourceDir);
    $this->fs->copy(Templates::path('Greetings.php'), $resourceDir . '/Greetings.php', true);
    if ($opts->withPwa) {
        $this->io->writeln('<info>Setting up Next.js PWA</info>');
        $pwaEntrypoint = $opts->withDocker ? 'https://localhost' : 'http://localhost:8000';
        (new NextPwaScaffold($this->io))->run($projectDir, $apiDir, $pwaEntrypoint);
    }
    if ($opts->withAdmin) {
        if (!$opts->withPwa) {
            // NextPwaScaffold installs nelmio/cors-bundle already; avoid duplicate composer call.
            $this->setupCorsForLocalhost($apiDir);
        }
        $this->io->writeln('<info>Setting up React-admin SPA</info>');
        $entrypoint = $opts->withDocker ? 'https://localhost' : 'http://localhost:8000';
        (new SymfonyAdminScaffold($this->io))->run($projectDir, $entrypoint);
    }
    if ($opts->withAgents) {
        (new AgentsScaffold($this->io))->write($projectDir);
    }
    $this->io->success(sprintf('Project created successfully at %s', $projectDir));
    $this->printNextSteps($projectName, $opts);
    return Command::SUCCESS;
}
