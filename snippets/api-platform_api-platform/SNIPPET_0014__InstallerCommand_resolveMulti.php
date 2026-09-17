<?php
/**
 * api-platform_api-platform:SNIPPET_0014
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/InstallerCommand.php
 * Linhas ......: 212-268
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Long Line, Complex Method, Boolean Parameter, Other, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string> $allowed
 * @param array<string> $defaults
 *
 * @return array<string>
 */
private function resolveMulti(SymfonyStyle $io, InputInterface $input, string $option, array $allowed, array $defaults, string $label, bool $allowEmpty = false): array
{
    $values = $input->getOption($option);
    if ([] !== $values) {
        if ($allowEmpty && \in_array('', $values, true)) {
            if ([] !== array_diff($values, [''])) {
                throw new InvalidArgumentException(sprintf('Cannot combine empty --%s with other values.', $option));
            }
            return [];
        }
        $unknown = array_diff($values, $allowed);
        if ([] !== $unknown) {
            throw new InvalidArgumentException(sprintf('Unknown --%s value(s): %s. Allowed: %s.', $option, implode(', ', $unknown), implode(', ', $allowed)));
        }
        return array_values(array_unique($values));
    }
    if (!$input->isInteractive()) {
        return $defaults;
    }
    // SymfonyQuestionHelper renders a multiselect default by looking up
    // each comma-separated token as a key of the choices array. Pass the
    // numeric indices of the default values to satisfy that lookup.
    $defaultKeys = array_keys(array_intersect($allowed, $defaults));
    $question = new ChoiceQuestion($label . ' (comma-separated)', $allowed, implode(',', $defaultKeys));
    $question->setMultiselect(true);
    if ($allowEmpty) {
        // ChoiceQuestion's constructor always installs a validator.
        $nativeValidator = $question->getValidator();
        \assert(null !== $nativeValidator);
        $question->setValidator(static function ($v) use ($nativeValidator): array {
            if (null === $v || '' === $v) {
                return [];
            }
            return array_values((array) $nativeValidator($v));
        });
    }
    return (array) $io->askQuestion($question);
}
