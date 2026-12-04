<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\NovedadController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use App\Models\User;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/* Helper para obtener el rol del usuario autenticado (1 = cliente, 2 = coach, 3 = recepcion) */
if (! function_exists('novagym_rol_actual')) {
    function novagym_rol_actual(): string
    {
        if (! Auth::check()) {
            return 'invitado';
        }

        $registro = DB::table('usuario')
            ->where('correo', Auth::user()->email)
            ->first();

        $fkRol = $registro->FK_Id_rol ?? 1;

        return match ((int) $fkRol) {
            2 => 'coach',
            3 => 'recepcion',
            default => 'cliente',
        };
    }
}

Route::get('/', function () {
    $rolActual = novagym_rol_actual();
    $usuarioGym = Auth::check()
        ? DB::table('usuario')->where('correo', Auth::user()->email)->first()
        : null;

    return view('welcome', compact('rolActual', 'usuarioGym'));
})->name('home');

/* Registro e Inicio de Sesión desde los modales de NOVA GYM */
Route::post('/register', function (Request $request) {
    $datos = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'rol_id' => ['nullable', 'integer', 'in:1,2,3'],
        'telefono' => ['nullable', 'string', 'max:30'],
        'tipo_documento' => ['nullable', 'string', 'max:10'],
        'documento' => ['nullable', 'string', 'max:30'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $passwordHash = Hash::make($datos['password']);
    $rolElegido = (int) ($datos['rol_id'] ?? 1);

    $user = User::create([
        'name' => $datos['name'],
        'email' => $datos['email'],
        'password' => $passwordHash,
    ]);

    if (class_exists(Usuario::class)) {
        Usuario::create([
            'nombre' => $datos['name'],
            'correo' => $datos['email'],
            'FK_Id_rol' => $rolElegido,
        ]);
    }

    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard');
})->name('register.store');

Route::post('/login', function (Request $request) {
    $credenciales = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credenciales)) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard'));
    }

    return back()->withErrors([
        'email' => 'Las credenciales no coinciden con nuestros registros.',
    ])->onlyInput('email');
})->name('login.store');

/* Rutas protegidas para usuarios autenticados */
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $rolActual = novagym_rol_actual();
        $usuarioGym = DB::table('usuario')->where('correo', Auth::user()->email)->first();

        return view('dashboard', compact('rolActual', 'usuarioGym'));
    })->name('dashboard');

    /* Adquirir membresía estando ya logueado */
    Route::post('/membresias/adquirir', function (Request $request) {
        $request->validate([
            'plan' => ['required', 'string'],
            'precio' => ['required', 'numeric'],
            'metodo_pago' => ['required', 'string'],
        ]);

        return back()->with('status', 'Solicitud de plan ' . $request->plan . ' registrada a nombre de ' . Auth::user()->name . '.');
    })->name('membresias.adquirir');

    /* CRUDs operativos */
    Route::resource('membresias', MembresiaController::class)->except(['create', 'show']);
    Route::resource('inventario', InventarioController::class)->except(['create', 'show']);
    Route::resource('asistencias', AsistenciaController::class)->except(['create', 'show']);
    Route::resource('novedades', NovedadController::class)->except(['create', 'show']);
    Route::resource('reportes', ReporteController::class)->except(['create', 'show']);
    Route::resource('usuarios', UsuarioController::class)->except(['create', 'show']);
    Route::get('reportes/exportar/csv', [ReporteController::class, 'exportarCsv'])->name('reportes.exportar');
});

if (file_exists(__DIR__.'/settings.php')) {
    require __DIR__.'/settings.php';
}

if (file_exists(__DIR__.'/auth.php')) {
    require __DIR__.'/auth.php';
}