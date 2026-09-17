<?php
/**
 * api-platform_api-platform:SNIPPET_0056
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ProcessRunner.php
 * Linhas ......: 25-38
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string>             $command
 * @param array<string, string>|null $env
 */
public function run(array $command, ?string $cwd = null, ?array $env = null, ?float $timeout = 600): void
{
    $process = new Process($command, $cwd, $env, null, $timeout);
    $this->io->writeln(sprintf('<comment>$ %s</>', $process->getCommandLine()));
    $process->setTty(Process::isTtySupported());
    $process->run(function (string $type, string $buffer): void {
        $this->io->write($buffer);
    });
    if (!$process->isSuccessful()) {
        throw new RuntimeException(sprintf('Command failed: %s', $process->getCommandLine()));
    }
}
