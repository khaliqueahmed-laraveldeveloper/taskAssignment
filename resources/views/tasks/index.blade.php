{{-- here we are using app layout for each page --}}
@extends('layouts.app')
{{--push content into content section of the laout--}}
@section('content')
@include('tasks.partials.taskModel')
<div class="container py-3">
    @if($errors->any())

        <div class="alert alert-danger dismissible show fade">

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>

            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
    
        </div>

    @endif
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif
    @if(session('message'))
        <div class="alert alert-info alert-dismissible fade show">
            {{ session('message') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif
</div>
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Tasks</h4>

        <a href="#" class="btn btn-primary" id="addTask" onclick="openAddModal()">
            + Create Task
        </a>
    </div>
    <div class="mx-auto mb-3 w-25">
                        <label class="form-label">Project Filter</label>
                        <select name="projectFilter" id="projectFilter" class="form-select">
                            <option value="">All</option>
                            
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" 
                                      {{ isset($projectId) && $projectId == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach

                        </select>
    </div>


    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Task Name</th>
                            <th>Priority</th>
                            <th>Project</th>
                            <th>Created At</th>
                            <th>Updated At</th>
                            <th width="150">Actions</th>
                        </tr>
                    </thead>

                    <tbody id="taskList">
                        @forelse($tasks as $task)
                            <tr data-id="{{ $task->id }}">
                                <td class="fw-semibold">{{ $task->name }}</td>

                                <td>
                                    <span class="badge bg-secondary">
                                        #{{ $task->priority }}
                                    </span>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $task->project->name }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $task->created_at }}
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted">
                                        {{ $task->updated_at }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <button  class="btn btn-sm btn-outline-primary" onclick="editTask({{$task}},this)">
                                            Edit
                                        </button>
                                            {{-- this form will send req and delete task --}}
                                        <form action="{{ route('tasks.destroy', $task->id) }}"
                                            method="post"
                                            onsubmit="return confirm('Are you sure you want to delete this task?')">

                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-outline-danger">
                                                Delete
                                            </button>

                                        </form>
                                        
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No tasks found for this project
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script>
new Sortable(document.getElementById('taskList'), {
    animation: 150,
    //function deal with order and call update on order of the task periority 
    onEnd: function () {

        let order = [];

        document.querySelectorAll('#taskList tr').forEach((row,index) => {
            order.push(row.dataset.id);

        // here we are going to update also ui because when backend will update then frontend should also reflect
        let badge = row.querySelector('.badge');

            if (badge) {
                badge.innerHTML = '#' + (index + 1);
            }
        });


        // console.log(order)

        fetch("{{route('tasks.reorder')}}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order })
        });
    }
});


// Open model Dinamically and create new task:
function openAddModal() {
console.log('open model');
    document.getElementById('taskId').value = '';
    document.getElementById('name').value = '';
    document.getElementById('projectId').value = '';
    document.getElementById('priority').value = '';

    document.getElementById('modalTitle').innerText = 'Create Task';

    const modalElement = document.getElementById('taskModal');
    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
    modalInstance.show();
    
}
//Open model for edit task details:
function editTask(task,ele) {
console.log(`task is ${task}`)

//pic updated priority because we keep update in badge
    let row = ele.closest('tr');
    let badge = row.querySelector('.badge');
    let priority = badge.innerText.replace('#', '').trim();

    document.getElementById('taskId').value = task.id;
    document.getElementById('name').value = task.name;
    document.getElementById('priority').value = priority;
    document.getElementById('projectId').value = task.project_id;

    document.getElementById('modalTitle').innerText = 'Edit Task';

    const modalElement = document.getElementById('taskModal');
    const modalInstance = bootstrap.Modal.getOrCreateInstance(modalElement);
    modalInstance.show();
}

//filter code 

document.getElementById('projectFilter').addEventListener('change', function () {

    let projectId = this.value;

    let url = "{{ route('tasks.index') }}";

    if (projectId) {
        url += "?projectId=" + projectId;
    }

    window.location.href = url;
});
</script>

@endsection