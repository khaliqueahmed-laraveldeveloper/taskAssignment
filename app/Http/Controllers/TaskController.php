<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $req)
    {
        $projects= Project::all();
        //here we also using filter for redring on the base of task if we want then

        if ($req->projectId) {
            $projectId=$req->projectId;
         $tasks= Task::where('project_id',$projectId )
                ->orderBy('priority')
                ->orderBY('created_at')
                ->get();
                return view('tasks.index', compact('tasks','projects','projectId'));

        }
        else{
        $tasks= Task::orderBy('priority')
                ->orderBY('created_at')
                ->get();
                return view('tasks.index', compact('tasks','projects'));
        }
        

    }

    //this fucntion will update the periority of the task
    // on the base of index when we move up or down
    public function reorder(Request $req)
    {
        //validation rule for incoming data
        $req->validate([
            'order' => 'required|array|min:1',
            'order.*' => 'required|integer|exists:tasks,id',
        ]);
        //this code will update the priority on the base of index
        foreach ($req->order as $index => $id) {

        Task::where('id', $id)->update([
            'priority' => $index + 1
        ]);
    }
    }

    // this method will be use to deal with update and create task both 
    public function store(StoreTaskRequest $req)
    {
       $response= Task::updateOrCreate(
        ['id'=>$req->taskId],
        [
            'name'=>$req->name,
            'priority'=>$req->priority,
            'project_id'=>$req->projectId,
        ]);
        //create message for response updated or create succfully or not 
        $message = $response->wasRecentlyCreated ? 'Task created successfully.' : 'Task updated successfully.';
       return redirect()->back()->with('message',$message);
        
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $response =$task->delete();
        return redirect()->back()->with('message','Task delete successuflly ');
    }
}
