<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0073
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Middleware/Check.php
 * Linhas ......: 18-39
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Empty Block, Empty Catch Block, High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @deprecated */
class Check extends BaseMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($this->auth->parser()->setRequest($request)->hasToken()) {
            try {
                $this->auth->parseToken()->authenticate();
            } catch (Exception $e) {
                //
            }
        }
        return $next($request);
    }
}
