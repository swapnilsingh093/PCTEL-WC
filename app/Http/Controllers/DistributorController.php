<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DistributorController extends Controller
{
    public function index()
    {
        $distributors = Distributor::orderBy('name')->paginate(10);

        return view('distributors.index')->with(['distributors' => $distributors]);
    }

    public function create()
    {
        return view('distributors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:distributors,name',
            'email' => 'required|email|max:255|unique:distributors,email',
            'logo' => 'required|file|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        Distributor::create([
            'name' => $request->name,
            'email' => $request->email,
            'logo' => $this->storeLogo($request),
            'is_enabled' => true,
        ]);

        \Session::flash('message', 'Distributor added successfully');

        return redirect()->route('distributors.index')->with('message_type', 'success');
    }

    public function edit(Request $request)
    {
        $distributor = Distributor::findOrFail($request->id);

        return view('distributors.create')->with(['distributor' => $distributor]);
    }

    public function update(Request $request)
    {
        $distributor = Distributor::findOrFail($request->id);

        $request->validate([
            'name' => 'required|string|max:255|unique:distributors,name,' . $distributor->id,
            'email' => 'required|email|max:255|unique:distributors,email,' . $distributor->id,
            'logo' => 'nullable|file|mimes:png,jpg,jpeg,webp,svg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->hasFile('logo')) {
            $this->deleteLogo($distributor->logo);
            $data['logo'] = $this->storeLogo($request);
        }

        $distributor->update($data);

        \Session::flash('message', 'Distributor updated successfully');

        return redirect()->route('distributors.index')->with('message_type', 'success');
    }

    public function toggle($id)
    {
        $distributor = Distributor::findOrFail($id);
        $distributor->is_enabled = ! $distributor->is_enabled;
        $distributor->save();

        $status = $distributor->is_enabled ? 'enabled' : 'disabled';

        \Session::flash('message', $distributor->name . ' is now ' . $status . '.');

        return redirect()->route('distributors.index')->with('message_type', 'success');
    }

    public function destroy(Request $request)
    {
        $distributor = Distributor::findOrFail($request->id);
        $this->deleteLogo($distributor->logo);
        $distributor->delete();

        \Session::flash('message', 'Distributor deleted successfully');

        return redirect()->route('distributors.index')->with('message_type', 'success');
    }

    private function storeLogo(Request $request): string
    {
        $file = $request->file('logo');
        $directory = public_path('images/distributors');
        File::ensureDirectoryExists($directory);

        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move($directory, $filename);

        return $filename;
    }

    private function deleteLogo(?string $filename): void
    {
        if (! $filename) {
            return;
        }

        $path = public_path('images/distributors/' . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
