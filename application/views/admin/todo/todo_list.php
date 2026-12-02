<?php
/* To-Do List View */
?>
<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="box box-block bg-white">
            <div class="box-header with-border">
                <h3 class="box-title"> <i class="fa fa-check-square-o"></i> My To-Do List </h3>
            </div>
            <div class="box-body">
                <div class="input-group m-b-2">
                    <input type="text" id="new_task_title" class="form-control input-lg" placeholder="What needs to be done?">
                    <span class="input-group-btn">
                        <button class="btn btn-primary btn-lg" type="button" onclick="addTask()">Add Task</button>
                    </span>
                </div>
                
                <div id="todo_list_container">
                    <?php $this->load->view('admin/todo/todo_items', array('todos' => $todos)); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Add Task allow Enter key
    $('#new_task_title').keypress(function(e){
      if(e.which == 13){
        addTask();
      }
    });

    function addTask() {
        var title = $('#new_task_title').val();
        if(title.trim() == '') return;
        
        $.ajax({
            url: '<?php echo site_url("admin/todo/add_task"); ?>',
            type: 'POST',
            data: {title: title},
            success: function(response) {
                $('#todo_list_container').html(response);
                $('#new_task_title').val('');
                toastr.success('Task added!');
            }
        });
    }

    function toggleTask(id, currentStatus) {
        var newStatus = currentStatus == 1 ? 0 : 1;
        $.ajax({
            url: '<?php echo site_url("admin/todo/update_status"); ?>',
            type: 'POST',
            data: {id: id, status: newStatus},
            success: function(response) {
                $('#todo_list_container').html(response);
            }
        });
    }

    function deleteTask(id) {
        if(!confirm('Are you sure?')) return;
        
        $.ajax({
            url: '<?php echo site_url("admin/todo/delete_task"); ?>',
            type: 'POST',
            data: {id: id},
            success: function(response) {
                $('#todo_list_container').html(response);
                toastr.warning('Task deleted.');
            }
        });
    }
</script>

<style>
    .todo-item {
        padding: 10px;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        transition: background 0.2s;
    }
    .todo-item:hover {
        background: #f9f9f9;
    }
    .todo-item.completed .todo-text {
        text-decoration: line-through;
        color: #888;
    }
    .todo-text {
        flex-grow: 1;
        font-size: 16px;
        margin-left: 10px;
        cursor: pointer;
    }
    .todo-actions {
        margin-left: 10px;
    }
    .checkbox-custom {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
</style>
