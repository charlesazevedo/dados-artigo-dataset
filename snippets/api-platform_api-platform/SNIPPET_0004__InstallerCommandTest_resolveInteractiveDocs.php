<?php
/**
 * api-platform_api-platform:SNIPPET_0004
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: tests/InstallerCommandTest.php
 * Linhas ......: 302-329
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return array<string>
 */
private function resolveInteractiveDocs(string $answer): array
{
    $command = new InstallerCommand();
    $input = new ArrayInput(['name' => 'demo', '--framework' => 'symfony', '--with-docker' => false, '--with-pwa' => false, '--with-admin' => false, '--format' => ['jsonld']]);
    $input->bind($command->getDefinition());
    $input->setInteractive(true);
    $stream = fopen('php://memory', 'r+');
    if (false === $stream) {
        throw new \RuntimeException('Could not open memory stream.');
    }
    fwrite($stream, $answer . "\n");
    rewind($stream);
    $input->setStream($stream);
    $io = new SymfonyStyle($input, new BufferedOutput());
    $method = new \ReflectionMethod($command, 'resolveOptions');
    $opts = $method->invoke($command, $io, $input, InstallerCommand::FRAMEWORK_SYMFONY);
    return $opts->docs;
}
