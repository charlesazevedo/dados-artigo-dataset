<?php
/**
 * api-platform_api-platform:SNIPPET_0044
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 247-278
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Long Line, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function printNextSteps(string $projectName, ScaffoldOptions $opts): void
{
    $this->io->writeln('');
    $this->io->writeln('<comment>Next steps:</comment>');
    $cdTarget = $opts->withPwa || $opts->withAdmin ? "{$projectName}/api" : $projectName;
    $this->io->writeln(sprintf('  cd %s', $cdTarget));
    if ($opts->withDocker) {
        $this->io->writeln('  docker compose up --wait');
        $this->io->writeln('  open https://localhost');
    } else {
        $this->io->writeln(null !== (new ExecutableFinder())->find('symfony') ? '  symfony server:start' : '  php -S 0.0.0.0:8000 -t public');
        $this->io->writeln('  open http://localhost:8000');
    }
    if ($opts->withPwa) {
        $this->io->writeln('');
        $this->io->writeln('  cd ../pwa');
        $this->io->writeln('  pnpm dev');
        $this->io->writeln('  open http://localhost:3000');
        $this->io->writeln('');
        $this->io->writeln('CORS is pre-configured to allow requests from localhost.');
    }
    if ($opts->withAdmin) {
        $this->io->writeln('');
        $this->io->writeln('  cd ../admin');
        $this->io->writeln('  npm run dev');
        $this->io->writeln('  open http://localhost:5173');
    }
    $this->io->writeln('');
}
