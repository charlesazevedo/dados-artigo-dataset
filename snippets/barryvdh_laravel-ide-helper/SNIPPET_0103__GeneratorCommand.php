<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0103
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/GeneratorCommand.php
 * Linhas ......: 28-180
 * Tipo ........: class
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code, Complex Method, Static Coupling, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * A command to generate autocomplete information for your IDE
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */
class GeneratorCommand extends Command
{
    /**
     * The console command name.
     *
     * @var string
     */
    protected $name = 'ide-helper:generate';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a new IDE Helper file.';
    /** @var \Illuminate\Config\Repository */
    protected $config;
    /** @var Filesystem */
    protected $files;
    /** @var Factory */
    protected $view;
    protected $onlyExtend;
    /**
     *
     * @param \Illuminate\Config\Repository $config
     * @param Filesystem $files
     * @param Factory $view
     */
    public function __construct(Repository $config, Filesystem $files, Factory $view)
    {
        $this->config = $config;
        $this->files = $files;
        $this->view = $view;
        parent::__construct();
    }
    /**
     * Execute the console command.
     *
     * @return void
     */
    public function handle()
    {
        if (file_exists(base_path() . '/vendor/compiled.php') || file_exists(base_path() . '/bootstrap/cache/compiled.php') || file_exists(base_path() . '/storage/framework/compiled.php')) {
            $this->error('Error generating IDE Helper: first delete your compiled file (php artisan clear-compiled)');
            return;
        }
        $filename = $this->argument('filename');
        // Add the php extension if missing
        // This is a backwards-compatible shim and can be removed in the future
        if (substr($filename, -4, 4) !== '.php') {
            $filename .= '.php';
        }
        if ($this->option('memory')) {
            $this->useMemoryDriver();
        }
        $helpers = '';
        if ($this->option('helpers') || $this->config->get('ide-helper.include_helpers')) {
            foreach ($this->config->get('ide-helper.helper_files', []) as $helper) {
                if (file_exists($helper)) {
                    $helpers .= str_replace(['<?php', '?>'], '', $this->files->get($helper));
                }
            }
        } else {
            $helpers = '';
        }
        $generator = new Generator($this->config, $this->view, $this->getOutput(), $helpers);
        if ($this->option('eloquent')) {
            $content = $generator->generateEloquent();
        } else {
            $content = $generator->generate();
        }
        $written = $this->files->put($filename, $content);
        if ($written !== false) {
            $this->info("A new helper file was written to {$filename}");
            if ($this->option('write_mixins')) {
                Eloquent::writeEloquentModelHelper($this, $this->files);
            }
        } else {
            $this->error("The helper file could not be created at {$filename}");
        }
    }
    protected function useMemoryDriver()
    {
        //Use a sqlite database in memory, to avoid connection errors on Database facades
        $this->config->set('database.connections.sqlite', ['driver' => 'sqlite', 'database' => ':memory:']);
        $this->config->set('database.default', 'sqlite');
    }
    /**
     * Get the console command arguments.
     *
     * @return array
     */
    protected function getArguments()
    {
        $filename = $this->config->get('ide-helper.filename');
        return [['filename', InputArgument::OPTIONAL, 'The path to the helper file', $filename]];
    }
    /**
     * Get the console command options.
     *
     * @return array
     */
    protected function getOptions()
    {
        $writeMixins = $this->config->get('ide-helper.write_eloquent_model_mixins');
        return [['write_mixins', 'W', InputOption::VALUE_OPTIONAL, 'Write mixins to Laravel Model?', $writeMixins], ['helpers', 'H', InputOption::VALUE_NONE, 'Include the helper files'], ['memory', 'M', InputOption::VALUE_NONE, 'Use sqlite memory driver'], ['eloquent', 'E', InputOption::VALUE_NONE, 'Only write Eloquent methods']];
    }
}
