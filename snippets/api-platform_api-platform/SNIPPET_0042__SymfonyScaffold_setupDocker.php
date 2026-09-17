<?php
/**
 * api-platform_api-platform:SNIPPET_0042
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyScaffold.php
 * Linhas ......: 170-198
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Long Line, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function setupDocker(string $apiDir): void
{
    $this->io->writeln('<info>Fetching Docker infrastructure from symfony-docker</info>');
    $tmpDir = sys_get_temp_dir() . '/symfony-docker-' . bin2hex(random_bytes(4));
    $this->fs->mkdir($tmpDir);
    try {
        // Pin to a specific SHA so every install gets identical Docker files.
        // GitHub allows shallow fetch by SHA (uploadpack.allowReachableSHA1InWant).
        $this->runner->run(['git', 'init', '--quiet', $tmpDir]);
        $this->runner->run(['git', '-C', $tmpDir, 'remote', 'add', 'origin', self::SYMFONY_DOCKER_REPO]);
        $this->runner->run(['git', '-C', $tmpDir, 'fetch', '--depth=1', '--quiet', 'origin', self::SYMFONY_DOCKER_REF]);
        $this->runner->run(['git', '-C', $tmpDir, 'checkout', '--quiet', 'FETCH_HEAD']);
        foreach (self::DOCKER_FILES as $name) {
            $src = $tmpDir . '/' . $name;
            $dst = $apiDir . '/' . $name;
            if (is_dir($src)) {
                $this->fs->mirror($src, $dst);
            } else {
                $this->fs->copy($src, $dst, true);
            }
        }
    } finally {
        $this->fs->remove($tmpDir);
    }
    $this->io->writeln('<info>Patching compose.yaml with Hydra+Mercure Link header</info>');
    (new ComposeOverrideWriter())->write($apiDir);
}
