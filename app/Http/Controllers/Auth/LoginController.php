<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Sobrescreve o campo usado para login.
     */
    public function username()
    {
        return 'usuario';
    }

    /**
     * Adiciona a credencial à validação do login.
     */
    protected function credentials(\Illuminate\Http\Request $request)
    {
        Log::info('=== LoginController::credentials ===', [
            'usuario' => $request->usuario,
            'credencial' => $request->credencial,
            'has_password' => !empty($request->password),
            'session_id' => session()->getId(),
            'csrf_token' => $request->input('_token'),
            'headers' => $request->headers->all()
        ]);

        $credencialId = \App\Models\Credencial::where('credencial', $request->credencial)->value('id');
        
        Log::info('Credencial encontrada', [
            'credencial_input' => $request->credencial,
            'credencial_id' => $credencialId
        ]);

        return [
            'usuario' => $request->usuario,
            'password' => $request->password,
            'credencial_id' => $credencialId,
        ];
    }

    /**
     * Sobrescreve o método de login para adicionar logs
     */
    public function login(Request $request)
    {
        Log::info('=== LoginController::login INICIADO ===', [
            'url' => $request->url(),
            'method' => $request->method(),
            'session_id' => session()->getId(),
            'csrf_token' => $request->input('_token'),
            'session_token' => session()->token(),
            'session_data' => session()->all()
        ]);

        try {
            $result = parent::login($request);
            Log::info('=== LoginController::login SUCESSO ===', [
                'result' => $result
            ]);
            return $result;
        } catch (\Exception $e) {
            Log::error('=== LoginController::login ERRO ===', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Sobrescreve o método de logout para adicionar logs
     */
    public function logout(Request $request)
    {
        Log::info('=== LoginController::logout ===', [
            'user_id' => auth()->id(),
            'session_id' => session()->getId()
        ]);

        return parent::logout($request);
    }
}
