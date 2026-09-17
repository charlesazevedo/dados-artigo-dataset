<?php
/**
 * api-platform_api-platform:SNIPPET_0032
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/NextPwaScaffold.php
 * Linhas ......: 36-81
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function run(string $projectDir, string $apiDir, string $apiEntrypoint = 'https://localhost'): void
{
    // The Flex recipe creates config/packages/nelmio_cors.yaml pre-configured
    // to read CORS_ALLOW_ORIGIN from the environment.
    $this->io->writeln('<info>Requiring nelmio/cors-bundle</info>');
    $this->runner->run(['composer', 'require', 'nelmio/cors-bundle'], $apiDir);
    $envFile = $apiDir . '/.env';
    if (!is_file($envFile)) {
        throw new RuntimeException(sprintf('Could not find %s.', $envFile));
    }
    FileWriter::write($envFile, self::patchCorsAllowOriginEnv((string) file_get_contents($envFile)));
    $pwaDir = $projectDir . '/pwa';
    $this->io->writeln('<info>Creating Next.js app with create-next-app</info>');
    $this->runner->run(self::createNextAppCommand('pwa'), $projectDir);
    if ($this->approvePnpmBuilds($pwaDir)) {
        $this->io->writeln('<info>Approving required pnpm build scripts</info>');
        $this->runner->run(['pnpm', 'install'], $pwaDir);
    }
    $this->io->writeln('<info>Installing API Platform frontend libraries</info>');
    $this->runner->run(['pnpm', 'add', ...self::JS_PACKAGES], $pwaDir);
    $pagePath = null;
    foreach ([$pwaDir . '/app/page.tsx', $pwaDir . '/src/app/page.tsx', $pwaDir . '/pages/index.tsx', $pwaDir . '/src/pages/index.tsx'] as $candidate) {
        if (is_file($candidate)) {
            $pagePath = $candidate;
            break;
        }
    }
    if (null === $pagePath) {
        throw new RuntimeException(sprintf('Could not find Next.js entry page in %s.', $pwaDir));
    }
    $this->fs->copy(Templates::path('pwa-page.tsx'), $pagePath, true);
    $envLocalFile = $pwaDir . '/.env.local';
    $existingEnv = is_file($envLocalFile) ? (string) file_get_contents($envLocalFile) : '';
    FileWriter::write($envLocalFile, self::appendNextPublicApiEntrypointEnv($existingEnv, $apiEntrypoint));
}
