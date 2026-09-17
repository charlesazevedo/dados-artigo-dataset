<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0078
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/ResolveController.php
 * Linhas ......: 22-172
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency, Dead Code, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Aimeos controller for dispatching requests.
 */
class ResolveController extends Controller
{
    private static $fcn = [];
    /**
     * Register a new resolver function.
     *
     * @param string $name Name of the resolver function
     * @param \Closure $fcn Resolver function
     */
    public static function register(string $name, \Closure $fcn)
    {
        self::$fcn[$name] = $fcn;
    }
    /**
     * Initializes the object.
     */
    public function __construct()
    {
        self::$fcn['product'] = function (\Aimeos\MShop\ContextIface $context, string $path) {
            return $this->product($context, $path);
        };
        self::$fcn['catalog'] = function (\Aimeos\MShop\ContextIface $context, string $path) {
            return $this->catalog($context, $path);
        };
    }
    /**
     * Returns the html of the resolved URLs.
     *
     * @param \Illuminate\Http\Request $request Laravel request object
     * @return \Illuminate\Http\Response Laravel response object containing the generated output
     */
    public function indexAction(\Illuminate\Http\Request $request)
    {
        if (($path = $request->route('path', $request->input('path'))) === null) {
            abort(404);
        }
        $context = app('aimeos.context')->get(true);
        foreach (array_reverse(self::$fcn) as $name => $fcn) {
            try {
                return call_user_func_array($fcn->bindTo($this, static::class), [$context, $path]);
            } catch (\Exception $e) {
                if ($e->getCode() !== 404) {
                    throw $e;
                }
            }
        }
        abort(404);
    }
    /**
     * Returns the category page if the give path can be resolved to a category.
     *
     * @param \Aimeos\MShop\ContextIface $context Context object
     * @param string $path URL path to resolve
     * @return Response Response object
     */
    protected function catalog(\Aimeos\MShop\ContextIface $context, string $path): ?\Illuminate\Http\Response
    {
        $item = \Aimeos\Controller\Frontend::create($context, 'catalog')->resolve($path);
        $view = Shop::view();
        $params = (Route::current() ? Route::current()->parameters() : []) + Request::all();
        $params += ['path' => $path, 'f_name' => $path, 'f_catid' => $item->getId(), 'page' => 'page-catalog-tree'];
        $helper = new \Aimeos\Base\View\Helper\Param\Standard($view, $params);
        $view->addHelper('param', $helper);
        foreach (app('config')->get('shop.page.catalog-tree') as $name) {
            $client = Shop::get($name);
            $params['aiheader'][$name] = $client->header();
            $params['aibody'][$name] = $client->body();
        }
        return Response::view(Shop::template('catalog.tree'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
    }
    /**
     * Returns the CMS page if the give path can be resolved to a CMS page.
     *
     * @param \Aimeos\MShop\ContextIface $context Context object
     * @param string $path URL path to resolve
     * @return Response Response object
     */
    protected function cms(\Aimeos\MShop\ContextIface $context, string $path): ?\Illuminate\Http\Response
    {
        \Aimeos\Controller\Frontend::create($context, 'cms')->resolve($path);
        $view = Shop::view();
        $params = (Route::current() ? Route::current()->parameters() : []) + Request::all();
        $params += ['path' => $path, 'page' => 'page-index'];
        $helper = new \Aimeos\Base\View\Helper\Param\Standard($view, $params);
        $view->addHelper('param', $helper);
        foreach (app('config')->get('shop.page.cms') as $name) {
            $client = Shop::get($name);
            $params['aiheader'][$name] = $client->header();
            $params['aibody'][$name] = $client->body();
        }
        return Response::view(Shop::template('page.index'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
    }
    /**
     * Returns the product page if the give path can be resolved to a product.
     *
     * @param \Aimeos\MShop\ContextIface $context Context object
     * @param string $path URL path to resolve
     * @return Response Response object
     */
    protected function product(\Aimeos\MShop\ContextIface $context, string $path): ?\Illuminate\Http\Response
    {
        $item = \Aimeos\Controller\Frontend::create($context, 'product')->resolve($path);
        $view = Shop::view();
        $params = (Route::current() ? Route::current()->parameters() : []) + Request::all();
        $params += ['path' => $path, 'd_name' => $path, 'd_prodid' => $item->getId(), 'page' => 'page-catalog-detail'];
        $helper = new \Aimeos\Base\View\Helper\Param\Standard($view, $params);
        $view->addHelper('param', $helper);
        foreach (app('config')->get('shop.page.catalog-detail') as $name) {
            $client = Shop::get($name);
            $params['aiheader'][$name] = $client->header();
            $params['aibody'][$name] = $client->body();
        }
        return Response::view(Shop::template('catalog.detail'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
    }
}
