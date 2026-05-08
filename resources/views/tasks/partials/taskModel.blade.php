<div class="modal fade" id="taskModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Task</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form method="POST" action="{{ route('tasks.store') }}" id="taskForm">
                    @csrf

                    <input type="hidden" name="taskId" id="taskId">

                    <div class="mb-3">
                        <label class="form-label">Task Name</label>
                        <input type="text" name="name" id="name" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priority</label>
                        <input type="number" name="priority" id="priority" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Project</label>
                        <select name="projectId" id="projectId" class="form-select">
                            <option value="">Select Project</option>

                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">
                                    {{ $project->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </form>

            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Close
                </button>

                <button type="submit" form="taskForm" class="btn btn-primary">
                    Save
                </button>
            </div>

        </div>

    </div>

</div>