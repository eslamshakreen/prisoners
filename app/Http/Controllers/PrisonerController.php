<?php

namespace App\Http\Controllers;
use App\Models\Prisoner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrisonerController extends Controller
{


    public function index(Request $request)
    {
        $search = $request->input('search');
        if ($search) {
            $prisoners = Prisoner::where('first_name', 'like', "%$search%")
                ->get();
        } else {
            $prisoners = Prisoner::all();
        }
        return view('index')->with('prisoners', $prisoners)->with('success', 'تم البحث بنجاح');

    }


    public function create()
    {
        return view('create');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required|min:5',
            'national_id' => 'required|numeric',
            'prisoner_number' => 'required|numeric',
            'prisoner_card_id' => 'nullable|numeric',

        ], [
            'first_name.required' => 'The first name is required',
            'last_name.required' => 'The last name is required',
            'national_id.required' => 'The national ID is required',
            'prisoner_number.required' => 'The prisoner number is required',
            'prisoner_card_id.required' => 'The prisoner card ID is required',
        ]);



        $prisoner = Prisoner::create($request->all());
        return redirect('/prisoners');
    }


    public function edit($id)
    {
        $prisoner = Prisoner::find($id);
        return view('edit', compact('prisoner'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'first_name' => 'required',
            'last_name' => 'required|min:5',
            'national_id' => 'required|numeric',
            'prisoner_number' => 'required|numeric',
            'prisoner_card_id' => 'nullable|numeric',
            'phone_number' => 'nullable|numeric',
            'date_of_birth' => 'nullable|date',
            'is_active' => 'nullable|boolean',
            'entry_date' => 'nullable|date',
        ]);



        $prisoner = Prisoner::find($id);
        $prisoner->update($data);
        return redirect('/prisoners');
    }

    public function destroy($id)
    {
        $prisoner = Prisoner::find($id);
        $prisoner->delete();

        return redirect('/prisoners')->with('error', 'تم حدف بيانات السجين بنجاح');
    }

}
