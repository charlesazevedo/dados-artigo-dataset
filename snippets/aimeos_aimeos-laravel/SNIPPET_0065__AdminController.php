<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0065
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/AdminController.php
 * Linhas ......: 22-55
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Controller providing the administration interface
 */
class AdminController extends Controller
{
    use AuthorizesRequests;
    /**
     * Returns the initial HTML view for the admin interface.
     *
     * @param \Illuminate\Http\Request $request Laravel request object
     * @return \Illuminate\Contracts\View\View View for rendering the output
     */
    public function indexAction(\Illuminate\Http\Request $request)
    {
        if (Auth::check() === false || $request->user()->can('admin', [AdminController::class, config('shop.roles', ['admin', 'editor'])]) === false) {
            return redirect()->guest(airoute('login', ['locale' => app()->getLocale()]));
        }
        $context = app('aimeos.context')->get(false);
        $siteManager = \Aimeos\MShop::create($context, 'locale/site');
        $siteId = current(array_reverse(explode('.', trim($request->user()->siteid, '.'))));
        $siteCode = $siteId ? $siteManager->get($siteId)->getCode() : config('shop.mshop.locale.site', 'default');
        $locale = $request->user()->langid ?: config('app.locale', 'en');
        $param = array('resource' => config('shop.panel', 'dashboard'), 'site' => Route::input('site', Request::get('site', $siteCode)), 'locale' => Route::input('locale', Request::get('locale', $locale)));
        return redirect()->route('aimeos_shop_jqadm_search', $param);
    }
}
