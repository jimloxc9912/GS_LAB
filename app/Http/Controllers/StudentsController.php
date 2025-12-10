<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class StudentsController extends Controller
{
    private $client;
    private $api;

    public function __construct()
    {
        $this->client = new Client();
        $this->api = env('API_URL');
    }

    public function index()
    {
        $response = $this->client->get($this->api);
        $students = json_decode($response->getBody(), true);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $this->client->post($this->api, [
            'json' => $request->all()
        ]);

        return redirect()->route('students.index');
    }

    public function edit($id)
    {
        $response = $this->client->get("$this->api/$id");
        $student = json_decode($response->getBody(), true);

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $this->client->put("$this->api/$id", [
            'json' => $request->all()
        ]);

        return redirect()->route('students.index');
    }

    public function destroy($id)
    {
        $this->client->delete("$this->api/$id");

        return redirect()->route('students.index');
    }
    public function updatePart(Request $request, $id)
{
    $this->client->patch("$this->api/$id", [
        'json' => [
            'email' => $request->email
        ]
    ]);

    return redirect()->route('students.index');
}

}

