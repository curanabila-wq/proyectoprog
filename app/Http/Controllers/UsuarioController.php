<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// ASUMIMOS que tienes un modelo llamado 'User' o 'Usuario'
use App\Models\User; // Aseg煤rate de que este sea el nombre correcto de tu modelo
use Illuminate\Support\Facades\Hash; // Para cifrar la contrase帽a
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

class UsuarioController extends Controller
{
    // ... (otras funciones como index, show, etc.)

    /**
     * Show the form for creating a new resource.
     * Muestra el formulario de registro.
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        // Esto busca y muestra el archivo de vista que creamos arriba:
        // resources/views/usuarios/create.blade.php
        return view('Usuario.create'); 
    }

    /**
     * Store a newly created resource in storage.
     * Procesa el formulario y guarda el usuario en la base de datos.
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
   public function store(Request $request)
    {
        // 1. Validaci贸n de los datos
        $request->validate([
            'Nombre' => 'required|string|max:255',
            'correo' => 'required|string|email|max:255|unique:USUARIO', 
            'password' => 'required|string|min:8|confirmed', 
        ], [
            'correo.unique' => 'Email ya existente',
            'password.confirmed' => 'Las contrase帽as no coinciden.',
        ]);

        // 2. Creaci贸n del Usuario
        $user = User::create([ // <-- Guardamos el usuario en una variable
            'Nombre' => $request->Nombre, 
            'correo' => $request->correo,
            'password' => Hash::make($request->password), 
        ]);
        
        // 3. 隆NUEVO! Iniciar sesi贸n autom谩ticamente
        Auth::login($user);

        // 4. Redirecci贸n al Dashboard
        return redirect()->route('dashboard');
    }
    public function showLoginForm()
    {
        // A futuro, aqu铆 deber铆as retornar tu vista de login:
        // return view('auth.login'); 

        // Por ahora, para que la ruta funcione y no d茅 error:
        return view('Usuario.login');
    }
    public function login(Request $request)
    {
        // Primero validamos los datos del formulario
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Usamos el modelo User que tiene 'correo' y 'password'
        // Intentamos autenticar al usuario
        if (Auth::attempt($credentials)) {
            // 脡xito: El correo y la contrase帽a coinciden
            
            $request->session()->regenerate(); // Regenera la sesi贸n por seguridad

            // Redirige al usuario a su "dashboard" o p谩gina de inicio
            // Cambia 'dashboard' por la ruta a la que quieres que vayan
            return redirect('dashboard');
        }

        // Error: Las credenciales no coinciden
        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('correo'); // Devuelve al usuario al login y muestra el error
    }
    
    // Cerrar sesi贸n
    public function logout(Request $request)
    {
         $request->session()->flush(); // Limpia los datos de sesi贸n
         return redirect('/login')->with('status', 'Sesi贸n cerrada correctamente.');
    }
    
    public function showEmailForm()
{
    return view('Usuario.recuperar_email');
}

public function sendResetLink(Request $request)
{
    $request->validate(['correo' => 'required|email']);
    $usuario = \DB::table('usuario')->where('correo', $request->correo)->first();

    if (!$usuario) {
        return back()->withErrors(['correo' => 'El correo no esta registrado.']);
    }

    // Generar token 煤nico y guardarlo temporalmente
    $token = Str::random(40);
    \DB::table('password_resets')->updateOrInsert(
        ['email' => $request->correo],
        ['token' => $token, 'created_at' => now()]
    );

    // Enlace de recuperaci贸n
    $enlace = route('password.resetForm', ['token' => $token]);

    // 馃毃 Para la demo (sin servidor de correo), mostramos el enlace en pantalla:
    return back()->with('status', "Enlace de recuperacion generado: <br><a href='$enlace'>$enlace</a>");

    // Si luego configur谩s env铆o de correo real:
    /*
    Mail::raw("Haz clic en este enlace para restablecer tu contrase帽a: $enlace", function ($msg) use ($request) {
        $msg->to($request->correo)
            ->subject('Recuperar contrase帽a');
    });
    return back()->with('status', 'Enlace de recuperaci贸n enviado a tu correo.');
    */
}

public function showResetForm($token)
{
    return view('Usuario.recuperar_password', compact('token'));
}

public function updatePassword(Request $request)
{
    // Validación con mensajes en español
    $request->validate([
        'token' => 'required',
        'password' => 'required|min:6|confirmed'
    ], [
        'password.required' => 'La nueva contraseña es obligatoria.',
        'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
        'password.confirmed' => 'Las contraseñas no coinciden.'
    ]);

    $registro = \DB::table('password_resets')->where('token', $request->token)->first();

    if (!$registro) {
        return back()->withErrors(['token' => 'Token inválido o expirado.']);
    }

    \DB::table('usuario')
        ->where('correo', $registro->email)
        ->update(['password' => bcrypt($request->password)]);

    // Eliminar el token ya usado
    \DB::table('password_resets')->where('token', $request->token)->delete();

    return redirect('/login')->with('status', 'Contraseña actualizada con exito.');
}


    // Generar copia de seguridad de datos del usuario
    public function generarBackup(Request $request)
   {
    $idUsuario = $request->session()->get('idUsuario');
    $tablas = ['usuario', 'gastos', 'ingreso']; // orden m谩s l贸gico: primero usuario
    $backup = "";

    foreach ($tablas as $tabla) {
        // Determinar el nombre correcto de la columna de usuario
        $columnaUsuario = match ($tabla) {
            'gastos' => 'USUARIO_idUsuario',
            'ingreso' => 'USUARIO_idUsuario',
            'usuario' => 'idUsuario',
            default => 'idUsuario',
        };

        $datos = \DB::table($tabla)
            ->where($columnaUsuario, $idUsuario)
            ->get();

        foreach ($datos as $fila) {
            $columnas = implode("`, `", array_keys((array)$fila));
            $valores = implode("', '", array_map('addslashes', (array)$fila));
            $backup .= "INSERT INTO `$tabla` (`$columnas`) VALUES ('$valores');\n";
        }
    }

    $nombreArchivo = 'backup_usuario_' . $idUsuario . '_' . now()->format('Y_m_d_H_i_s') . '.sql';
    return response($backup)
        ->header('Content-Type', 'application/sql')
        ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');
    }
    
    public function generarBackupJson(Request $request)
   {
    $idUsuario = $request->session()->get('idUsuario');

    // Obtener datos del usuario
    $usuario = \DB::table('usuario')
        ->where('idUsuario', $idUsuario)
        ->first();

    // Obtener ingresos del usuario
    $ingresos = \DB::table('ingreso')
        ->where('USUARIO_idUsuario', $idUsuario)
        ->get();

    // Obtener gastos del usuario
    $gastos = \DB::table('gastos')
        ->where('USUARIO_idUsuario', $idUsuario)
        ->get();

    // Estructurar los datos en formato JSON
    $data = [
        'usuario' => $usuario,
        'ingresos' => $ingresos,
        'gastos' => $gastos,
        'fecha_backup' => now()->toDateTimeString(),
    ];

    // Convertir a JSON con formato legible
    $jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    // Nombre del archivo
    $nombreArchivo = 'backup_usuario_' . $idUsuario . '_' . now()->format('Y_m_d_H_i_s') . '.json';

    // Descargar el archivo
    return response($jsonData)
        ->header('Content-Type', 'application/json')
        ->header('Content-Disposition', 'attachment; filename="' . $nombreArchivo . '"');
    }
}