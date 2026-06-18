<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operacion;

class OperacionesController extends Controller
{
    // 1. Fórmula cuadrática
    public function cuadratica(Request $request)
    {
        $a = $request->a;
        $b = $request->b;
        $c = $request->c;

        $d = ($b * $b) - (4 * $a * $c);

        $x1 = (-$b + sqrt($d)) / (2 * $a);
        $x2 = (-$b - sqrt($d)) / (2 * $a);

        return "x1 = $x1 , x2 = $x2";
    }

    // 2. Área del triángulo
    public function triangulo(Request $request)
    {
        $base = $request->base;
        $altura = $request->altura;

        $area = ($base * $altura) / 2;

        return "Area = $area";
    }

    // 3. Área del círculo
    public function circulo(Request $request)
    {
        $radio = $request->radio;

        $area = 3.1416 * $radio * $radio;

        return "Area = $area";
    }

    // 4. Factorial
    public function factorial(Request $request)
    {
        $numero = $request->numero;
        $factorial = 1;

        for ($i = 1; $i <= $numero; $i++)
        {
            $factorial = $factorial * $i;
        }

        return "Factorial = $factorial";
    }

    // 5. Número primo
    public function primo(Request $request)
    {
        $numero = $request->numero;
        $contador = 0;

        for ($i = 1; $i <= $numero; $i++)
        {
            if ($numero % $i == 0)
            {
                $contador++;
            }
        }

        if ($contador == 2)
        {
            return "Es primo";
        }
        else
        {
            return "No es primo";
        }
    }

    // 6. Números amigos
    public function amigos(Request $request)
    {
        $a = $request->a;
        $b = $request->b;

        $sumaA = 0;
        $sumaB = 0;

        for ($i = 1; $i < $a; $i++)
        {
            if ($a % $i == 0)
            {
                $sumaA = $sumaA + $i;
            }
        }

        for ($i = 1; $i < $b; $i++)
        {
            if ($b % $i == 0)
            {
                $sumaB = $sumaB + $i;
            }
        }

        if ($sumaA == $b && $sumaB == $a)
        {
            return "Son amigos";
        }
        else
        {
            return "No son amigoss";
        }
    }
}