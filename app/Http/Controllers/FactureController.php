<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\FactureMail;
use App\Models\User;
use App\Models\Vente;

class FactureController extends Controller
{
    public function generate(Request $request)
    {
        $client_id = $request->input('client_id');
        $date = $request->input('date');

        // Retrieve the client
        $client = User::find($client_id);
        if (!$client) {
            return redirect()->back()->withErrors(['error' => 'Client not found.']);
        }

        // Retrieve sales for the client on the given date
        $ventes = Vente::where('clients_id', $client_id)
                        ->whereDate('created_at', $date)
                        ->with('produit')
                        ->get();

        if ($ventes->isEmpty()) {
            return redirect()->back()->withErrors(['error' => 'No sales found for this client on this date.']);
        }

        // Send the email
        $details = [
            'client' => $client,
            'ventes' => $ventes,
            'date' => $date
        ];

        Mail::to($client->email)->send(new FactureMail($details));

        return redirect()->back()->with('success', 'Email sent successfully to ' . $client->name);
    }
}
