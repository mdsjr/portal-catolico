<?php

namespace App\Http\Controllers;

use App\Models\Candle;

class CandleController extends Controller
{
    public function store()
    {
        $candle = new Candle();
        $candle->expires_at = now()->addHours(12);
        $candle->save(); // grava no banco

        return redirect('/')->with('status', 'Sua vela foi acesa!');
    }
}