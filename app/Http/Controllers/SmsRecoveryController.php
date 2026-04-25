<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Twilio\Rest\Client;

class SmsRecoveryController extends Controller
{
    // 1. Mostrar formulario
    public function form()
    {
        return view('auth.sms-recovery');
    }

    // 2. Enviar código SMS
    public function sendCode(Request $request)
    {
        $request->validate([
            'phone' => 'required|exists:users,phone'
        ]);

        // Buscar usuario
        $user = User::where('phone', $request->phone)->first();

        // Generar código
        $code = rand(100000, 999999);

        // Guardar código
        DB::table('sms_codes')->updateOrInsert(
            ['phone' => $request->phone],
            [
                'code' => $code,
                'expires_at' => Carbon::now()->addMinutes(5),
                'updated_at' => now(),
                'created_at' => now()
            ]
        );

        // Enviar SMS REAL
        $client = new Client(
            env('TWILIO_SID'),
            env('TWILIO_AUTH_TOKEN')
        );

        $client->messages->create(
            $request->phone,
            [
                'from' => env('TWILIO_PHONE'),
                'body' => "Tu código de recuperación es: $code"
            ]
        );

        return back()->with('success', 'Código enviado por SMS');
    }

    // 3. Verificar código
    public function verifyCode(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'code' => 'required'
        ]);

        $record = DB::table('sms_codes')
            ->where('phone', $request->phone)
            ->where('code', $request->code)
            ->first();

        if (!$record) {
            return back()->withErrors(['code' => 'Código incorrecto']);
        }

        if (Carbon::now()->gt($record->expires_at)) {
            return back()->withErrors(['code' => 'Código expirado']);
        }

        return view('auth.reset-password-sms', [
            'phone' => $request->phone
        ]);
    }

    // 4. Cambiar contraseña
    public function resetPassword(Request $request)
    {
        $request->validate([
            'phone' => 'required',
            'password' => 'required|confirmed|min:6'
        ]);

        $user = User::where('phone', $request->phone)->first();

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Contraseña actualizada');
    }
}