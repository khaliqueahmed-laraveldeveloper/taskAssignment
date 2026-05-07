{{-- here we are using app layout for each page --}}
@extends('layouts.app')
{{--push content into content section of the laout--}}
@section('content')
@include('tasks.partials.taskModel')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Tasks</h4>

        <a href="#" class="btn btn-primary" id="addTask" onclick="openAddModal()">
            + Create Task
        </a>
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
                                    <div class="d-flex gap-2">
                                        <a href="#" class="btn btn-sm btn-outline-primary editBtn">
                                            Edit
                                        </a>

                                        <a href="#" class="btn btn-sm btn-outline-danger">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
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
// new Sortable(document.getElementById('taskList'), {
//     animation: 150,
//     onEnd: function () {

//         let order = [];

//         document.querySelectorAll('#taskList tr').forEach((row) => {
//             order.push(row.dataset.id);
//         });

//         fetch('/tasks/reorder', {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': '{{ csrf_token() }}'
//             },
//             body: JSON.stringify({ order })
//         });
//     }
// });

// document.querySelectorAll('.editBtn').forEach(btn => {
//     btn.addEventListener('click', function () {

//         let id = this.dataset.id;

//         fetch(`/tasks/${id}`)
//             .then(res => res.json())
//             .then(data => {

//                 document.querySelector('#task-name').value = data.name;
//                 document.querySelector('#project-id').value = data.project_id;

//                 new bootstrap.Modal(document.getElementById('taskModal')).show();
//             });
//     });
// });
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
// function editTask(task) {

//     document.getElementById('taskId').value = task.id;
//     document.getElementById('name').value = task.name;
//     document.getElementById('projectId').value = task.project_id;

//     document.getElementById('modalTitle').innerText = 'Edit Task';

//     new bootstrap.Modal(document.getElementById('taskModal')).show();
// }
</script>

@endsection