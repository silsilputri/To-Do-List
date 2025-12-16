<?php

namespace App\Http\Controllers;

//import model Task

use App\Models\Lists;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $max_data = 5;

        if (request('search')) {
            // menampilkan pencarian data
            $data=Task::where('task', 'like', '%' . request('search') . '%')->paginate($max_data)->withQueryString();
        } else {
            // menampilkan data
            $data = Task::orderBy('id', 'desc')->paginate($max_data);
        }

        // tampilkan data ke view
        return view("task.app", compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // validasi form
        $request->validate([
            'id_list' => 'required|exists:lists,id',
        ], [
            'task.required' => 'Task field is required',
            'id_list.required' => 'List is required',
            'id_list.exists' => 'Selected list does not exist',
        ]);
        // data yang akan disimpan
        $list = Lists::where('id', $request->id_list)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        Task::create([
            'id_list' => $request->id_list,
            'task' => $request->task,
            'is_done' => '0',
        ]);

        return redirect()->back()->with('success', 'The new task had successfully saved.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // validasi form
        $request->validate([
            'task' => 'required|min:5',
            'is_done' => 'required|in:0,1',
        ]);

        $task = Task::findOrFail($id);

        $list = Lists::where('id', $task->id_list)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $task->update([
            'task' => $request->task,
            'is_done' => $request->is_done,
        ]);

        return redirect()->back()->with('success', 'The task had successfully updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        
        $list = lists::where('id', $task->id_list)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $task->delete();
        return redirect()->back()->with('success', 'The task had successfully deleted.');
    }
}
