<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\ActivityLog;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $query = Client::query();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('client_code', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('company_name', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('client_type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clients = $query->withCount('cases')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function create()
    {
        $clientCode = Client::generateClientCode();
        return view('clients.create', compact('clientCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_type' => ['required', 'in:individual,corporate,organization,government'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'tax_id' => ['nullable', 'string', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['client_code'] = Client::generateClientCode();

        $client = Client::create($validated);

        ActivityLog::record('created', "New client created: {$client->name} ({$client->client_code})", $client);

        return redirect()->route('clients.show', $client->id)
            ->with('success', 'Client registered successfully.');
    }

    public function show(Client $client)
    {
        $client->load([
            'cases.category',
            'cases.court',
            'invoices.payments',
            'payments.legalCase',
            'documents',
            'tasks',
            'appointments'
        ]);

        return view('clients.show', compact('client'));
    }

    public function edit(Client $client)
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'client_type' => ['required', 'in:individual,corporate,organization,government'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'company_name' => ['nullable', 'string', 'max:150'],
            'tax_id' => ['nullable', 'string', 'max:50'],
            'emergency_contact' => ['nullable', 'string', 'max:150'],
            'notes' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $client->update($validated);

        ActivityLog::record('updated', "Client updated: {$client->name} ({$client->client_code})", $client);

        return redirect()->route('clients.show', $client->id)
            ->with('success', 'Client details updated successfully.');
    }

    public function destroy(Client $client)
    {
        $clientName = $client->name;
        $client->delete();

        ActivityLog::record('deleted', "Client archived/deleted: {$clientName}", $client);

        return redirect()->route('clients.index')
            ->with('success', "Client {$clientName} was successfully deleted.");
    }
}
