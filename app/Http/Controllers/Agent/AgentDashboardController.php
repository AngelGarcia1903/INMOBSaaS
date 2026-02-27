<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class AgentDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        // Traemos las citas asignadas a este asesor
        $appointments = Appointment::where('agent_id', $user->id)->with('property')->get();
        // Traemos sus notas
        $notes = Note::where('user_id', $user->id)->latest()->get();

        return view('agent.dashboard', compact('appointments', 'notes'));
    }
}
