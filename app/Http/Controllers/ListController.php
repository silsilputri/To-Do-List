<?php

namespace App\Http\Controllers;

use App\Models\Lists;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ListController extends Controller
{
    public function index()
    {
        $lists = Lists::where('user_id', Auth::id())
            ->withCount([
                'tasks',
                'tasks as completed_tasks' => function ($q) {
                    $q->where('is_done', 1);
                }
            ])
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('Task.app', compact('lists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
        ]);

        Lists::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'List created successfully!');
    }

    public function show($id)
    {
        $list = Lists::where('user_id', Auth::id())
            ->findOrFail($id);
        
        $tasks = $list->tasks()
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $notStartedCount = $list->tasks()->where('is_done', '0')->count();
        $completedCount = $list->tasks()->where('is_done', '1')->count();
        $totalTasks = $list->tasks()->count();
        
        return view('task.detail', compact('list', 'tasks', 'notStartedCount', 'completedCount', 'totalTasks'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
        ]);

        $list = Lists::where('user_id', Auth::id())->findOrFail($id);
        
        $list->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'List updated successfully!');
    }

    public function destroy($id)
    {
        $list = Lists::where('user_id', Auth::id())->findOrFail($id);
        $list->delete();

        return redirect()->route('lists.index')->with('success', 'List deleted successfully!');
    }
}