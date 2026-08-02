<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\AgentCommission;
use App\Models\Course;
use Illuminate\Http\Request;

class AgentController extends Controller
{

    public function index()
    {
        $courses = Course::all();
        $agents  = Agent::all();
        $agents_commission = AgentCommission::all();

        return view('admin.agent.index', compact('agents', 'courses', 'agents_commission'));
    }


    public function show($id)
    {
        $agent = Agent::with(['commissions.course'])->findOrFail($id);
        // dd($id);
        return view('admin.agent.show', compact('agent'));
    }



    public function create()
    {
        $courses = Course::all();
        // dd( $courses);
        $agents  = Agent::all();
        return view('admin.agent.create', compact('agents', 'courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                 => 'required',
            'gender'               => 'required',
            'email'                => 'required',
            'phone'                => 'required',
            'altr_phone'                => 'required',
            'dob'                  => 'required',
            'address'              => 'required',
            'qualification'        => 'required',
            'experience'           => 'required',
            'joining_date'         => 'required',
            'photo'                => 'required',
            'adhaar_number'        => 'required',
            'adhaar_photo'         => 'required',
            'pan_number'           => 'required',
            'pan_photo'            => 'required',
            'status'               => 'required',
        ]);
        $data = [
            'name' =>   $request->name,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'altr_phone' => $request->altr_phone,
            'dob' => $request->dob,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'experience' => $request->experience,
            'joining_date' => $request->joining_date,
            'adhaar_number' => $request->adhaar_number,
            'pan_number' => $request->pan_number,
            'status' => $request->status ?? 0,

        ];

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('teachers/photos', 'public');
        }
        if ($request->hasFile('adhaar_photo')) {
            $data['adhaar_photo'] = $request->file('adhaar_photo')->store('teachers/adhaar', 'public');
        }
        if ($request->hasFile('pan_photo')) {
            $data['pan_photo'] = $request->file('pan_photo')->store('teachers/pan', 'public');
        }

        $agent = Agent::create($data);
        if ($request->has('course')) {
            foreach ($request->course as $index => $courseId) {
                if (!$courseId || !$request->price[$index]) {
                    continue;
                }
                AgentCommission::create([
                    'agent_id' => $agent->id,
                    'course_id'  => $courseId,
                    'price'      => $request->price[$index],
                ]);
            }
        }
        return redirect()->route('agent.index')->with('success', 'Teacher added successfully.');
    }
    public function edit($id)
    {
        $courses = Course::all();
        //  $agents  = Agent::all();
        $edit_agent = Agent::with('commissions')->findOrFail($id);
        return view('admin.agent.edit', compact('edit_agent', 'courses'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'                 => 'required',
            'gender'               => 'required',
            'email'                => 'required',
            'phone'                => 'required',
        ]);

        $agent = Agent::findOrFail($id);
        $data = [
            'name' =>   $request->name,
            'gender' => $request->gender,
            'email' => $request->email,
            'phone' => $request->phone,
            'altr_phone' => $request->altr_phone,
            'dob' => $request->dob,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'experience' => $request->experience,
            'joining_date' => $request->joining_date,
            'adhaar_number' => $request->adhaar_number,
            'pan_number' => $request->pan_number,
            'status' => $request->status ?? 0,
        ];

        if ($request->hasFile('photo')) {
            if ($agent->photo && file_exists(storage_path('app/public/' . $agent->photo))) {
                unlink(storage_path('app/public/' . $agent->photo));
            }
            $data['photo'] = $request->file('photo')->store('teachers/photos', 'public');
        }
        if ($request->hasFile('adhaar_photo')) {
            if ($agent->adhaar_photo && file_exists(storage_path('app/public/' . $agent->adhaar_photo))) {
                unlink(storage_path('app/public/' . $agent->adhaar_photo));
            }
            $data['adhaar_photo'] = $request->file('adhaar_photo')->store('teachers/adhaar', 'public');
        }
        if ($request->hasFile('pan_photo')) {
            if ($agent->pan_photo && file_exists(storage_path('app/public/' . $agent->pan_photo))) {
                unlink(storage_path('app/public/' . $agent->pan_photo));
            }
            $data['pan_photo'] = $request->file('pan_photo')->store('teachers/pan', 'public');
        }

        $agent->update($data);
        AgentCommission::where('agent_id', $agent->id)->delete();

        if ($request->has('course')) {
            foreach ($request->course as $index => $courseId) {
                if (!$courseId || !$request->price[$index]) {
                    continue;
                }
                AgentCommission::create([
                    'agent_id' => $agent->id,
                    'course_id'  => $courseId,
                    'price'      => $request->price[$index],
                ]);
            }
        }

        return redirect()->route('agent.index')->with('success', 'Teacher updated successfully.');
    }

    public function destroy($id)
    {
        $agent = Agent::findOrFail($id);
        AgentCommission::where('agent_id', $agent->id)->delete();
        $agent->delete();
        return redirect()->route('agent.index')
            ->with('success', 'Agent deleted successfully.');
    }
}
