<?php

namespace App\Http\Controllers;

use App\Enum\Roles;
use App\Models\User;
use Carbon\Carbon;
use Devrabiul\ToastMagic\Facades\ToastMagic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rule;
use Nembie\IbanRule\ValidIban;

class PlannerController extends Controller
{
    public function index()
    {
        $planners = (new \App\Repositories\UserRepository)->getPlanners();

        return view('planners.index')->with('planners', $planners);
    }

    public function create()
    {
        return view('planners.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'iban' => preg_replace('/\s+/', '', (string) $request->input('iban')),
        ]);

        $validated = $request->validate([
            'first_name' => 'required|max:255',
            'infix' => 'nullable|max:255',
            'last_name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users',
            'phone_number' => 'required|numeric',
            'iban' => ['required', new ValidIban],
        ]);

        try {
            $user = new User;
            $user->first_name = $validated['first_name'];
            $user->infix = $validated['infix'];
            $user->last_name = $validated['last_name'];
            $user->email = $validated['email'];
            $user->phone_number = $validated['phone_number'];
            $user->iban = $validated['iban'];
            $user->role = Roles::PLANNER;
            $user->save();

            Password::sendResetLink(['email' => $validated['email']]);
        } catch (\Exception $exception) {
            return redirect()->route('planners.create')->with('error', $exception->getMessage());
        }

        ToastMagic::success('Planner aangemaakt.');

        return redirect('/planners');
    }

    public function edit($id)
    {
        $planner = User::find($id);

        return view('planners.edit')->with('planner', $planner);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->merge([
            'iban' => preg_replace('/\s+/', '', (string) $request->input('iban')),
        ]);

        $validated = $request->validate([
            'first_name' => 'required|max:255',
            'infix' => 'nullable|max:255',
            'last_name' => 'required|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone_number' => 'required|numeric',
            'iban' => ['required', new ValidIban],
        ]);

        $user->first_name = $validated['first_name'];
        $user->infix = $validated['infix'];
        $user->last_name = $validated['last_name'];
        $user->email = $validated['email'];
        $user->phone_number = $validated['phone_number'];
        $user->iban = $validated['iban'];
        $user->save();

        ToastMagic::success('Planner aangepast.');

        return redirect('/planners');
    }

    public function destroy($id)
    {
        $user = User::find($id);
        $user->deleted_at = Carbon::now();
        $user->save();

        ToastMagic::success('Planner verwijderd.');

        return redirect('/planners');
    }
}
