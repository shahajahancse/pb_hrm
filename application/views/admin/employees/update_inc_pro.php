<?php $session = $this->session->userdata('username');?>
<?php $currentUserRoleId = isset($session['role_id']) ? (int)$session['role_id'] : 0;?>
<?php $get_animate = $this->Xin_model->get_content_animate();?>
<style>
    .table {
        width: 92%;
        margin-bottom: 14px;
    }
</style>

<div class="box mb-4 <?php echo $get_animate;?>">
    <div class="container">
        <div class="col-md-3"> </div>
        <div class="col-md-4" style="margin-top: 15px;">
            <div class="form-group">
                <select class="form-control" onchange="emp_inc_pro(this)" data-plugin="select_hrm" placeholder="Search Item" >
                <option> -- Search Item -- </option>
                <?php foreach ($results as $key => $row) { ?>
                    <option data-name="<?= $row->first_name . ' ' . $row->last_name ?>" value="<?= $row->user_id ?>"> <?= $row->first_name .' '. $row->last_name ?> </option>
                <?php } ?>
                </select>
            </div>
        </div>

        <table class="table table-bordered table-sm table-striped">
            <tr style="background: #e8e8e8">
                <th colspan="8" style="color: blue;" id="emp_name"> </th>
            </tr>
            <tr>
                <th>Sl</th>
                <th>Type</th>
                <th>Effective Date</th>
                <th>End Date</th>
                <th>Old Salary</th>
                <th>Increment</th>
                <th>New Salary</th>
                <th>Action</th>
            </tr>
            <tbody id="appRowDiv">
            </tbody>
        </table>
    </div>
</div>


<?php if($this->session->flashdata('success')):?>
  <div class="alert alert-success" id="flash_message">
    <?php echo $this->session->flashdata('success');?>
  </div>
<?php endif; ?>


<script type="text/javascript">
    var currentUserRoleId = <?= json_encode($currentUserRoleId) ?>;

    function emp_inc_pro(el){
        let option = el.options[el.selectedIndex];
        let user_id = el.value;
        let name = option.dataset.name;
        $('#emp_name').text(name);

        $.ajax({
            type: "GET",
            url: "<?php echo base_url('admin/employees/emp_inc_pro_by_ajax/'); ?>" + user_id,
            dataType: "json",
            success: function(response) {
                let items = '';
                let readOnlyAttr = (currentUserRoleId !== 1) ? 'readonly' : '';
                $.each(response, function(index, row) {
                    if (row.status == 1) {
                        type = 'Probation to Regular';
                    } else if (row.status == 2) {
                        type = 'Increment';
                    } else if (row.status == 3) {
                        type = 'Promotion';
                    } else if (row.status == 4) {
                        type = 'Intern to Probation';
                    } else if (row.status == 5) {
                        type = 'Intern to Regular';
                    } else {
                        type = 'Salary Review';
                    }

                    items += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${type}</td>
                            <td><input type="date" name="effective_date[]" class="form-control" value="${row.effective_date}" ${readOnlyAttr}></td>
                            <td><input type="date" name="end_date[]" class="form-control" value="${row.end_date}" ${readOnlyAttr}></td>
                            <td><input type="text" name="old_salary[]" class="form-control" value="${row.old_salary}" ${readOnlyAttr}></td>
                            <td><input type="text" name="salary_diff[]" class="form-control" value="${row.new_salary - row.old_salary}" ${readOnlyAttr}></td>
                            <td><input type="text" name="new_salary[]" class="form-control" value="${row.new_salary}" ${readOnlyAttr}></td>
                            <td>
                            <input type="hidden" name="inc_id[]" value="${row.id}">
                            <button type="button" class="btn btn-primary btn-sm" onclick="updateRow(this)">  Update </button>
                            <br>
                            <button style="margin-top: 5px;" type="button" class="btn btn-danger btn-sm" onclick="removeRow(this, '${row.id}')">Remove</button>
                            </td>
                        </tr>
                    `;
                });

                $('#appRowDiv').empty();
                $('#appRowDiv').append(items);
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }

    $(document).ready(function(){
        // get designations
        $('[data-plugin="select_hrm"]').select2($(this).attr('data-options'));
        $('[data-plugin="select_hrm"]').select2({ width:'100%' });
    });

    function removeRow(btn, inc_id) {
        if (currentUserRoleId !== 1) {
            alert('Only Super Admin can remove/delete record. Please contact Super Admin.');
            return false;
        }
        if (!confirm('Are you sure you want to delete this record?')) {
            return;
        }
        $.ajax({
            url: '<?php echo base_url('admin/employees/delete_inc_pro/'); ?>' + inc_id,
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                if(res.status){
                    $(btn).closest('tr').remove();
                    alert(res.message);
                }else{
                    alert(res.message);
                }
            },
            error: function(xhr) {
                console.log(xhr.responseText);
                alert('Delete failed.');
            }
        });
    }
</script>

<script>
    function updateRow(btn){
        if (currentUserRoleId !== 1) {
            alert('Only Super Admin can update record. Please contact Super Admin.');
            return false;
        }
        let tr = $(btn).closest('tr');
        let data = {
            id: tr.find('input[name="inc_id[]"]').val(),
            effective_date: tr.find('input[name="effective_date[]"]').val(),
            end_date: tr.find('input[name="end_date[]"]').val(),
            old_salary: tr.find('input[name="old_salary[]"]').val(),
            salary_diff: tr.find('input[name="salary_diff[]"]').val(),
            new_salary: tr.find('input[name="new_salary[]"]').val()
        };

        $.ajax({
            url: '<?php echo base_url('admin/employees/inc_pro_update'); ?>',
            type: 'POST',
            data: data,
            dataType: 'json',
            success: function(res){
                if(res.status){
                    alert('Updated Successfully');
                }else{
                    alert(res.message);
                }
            },
            error:function(xhr){
                console.log(xhr.responseText);
                alert('Update Failed');
            }
        });
    }
</script>


<script>
  $(function() {$("#flash_message").hide(2000);});
</script>



