<style>
    .btn-add-exp {
        background: #000;
        color: white;
        border-radius: 20px;
        font-size: 12px;
        padding: 5px 15px;
        border: none;
    }

    .card-body {
        background: #fff;
        color: #000;
        padding-bottom: 15px;
    }
    .row {
        margin-right: -5px;
        margin-left: -5px;
    }
    .hr {
        margin-top: 0px;
        margin-bottom: 15px;
        border-top: 1px solid #909fb7;
    }
    .table {
        margin-bottom: 10px !important;
    }
</style>

<div class="header-body">
    <h4 style="font-weight: 800; color: #32325d;">Add Travel Allowance (TA)</h4>
</div>

<?php
    if ($this->session->flashdata('error')) {
        echo $this->session->flashdata('error');
    }
    if ($this->session->flashdata('success')) {
        echo $this->session->flashdata('success');
    }
?>

<div class="card-body">
    <div class="row">
        <?php echo form_open_multipart(site_url('new_movement/add_ta_manual'), array('method' => 'post' )); ?>
            <div class="row">
                <div class="col-md-4">
                <div class="form-group">
                        <label for="date">Employee <span class="text-danger">*</span></label>
                        <select name="emp_id" class="form-control form-control-sm " required>
                            <option value="">Select Employee</option>
                            <?php foreach ($emps as $emp) { ?>
                                <option value="<?php echo $emp->user_id; ?>"><?php echo $emp->first_name . ' ' . $emp->last_name; ?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date">Movement / Meeting Purpose <span class="text-danger">*</span></label>
                        <input type="text" name="purpose" class="form-control form-control-sm" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="form-group">
                        <label for="amount">Date <span class="text-danger">*</span></label>
                        <input type="date" name="date" class="form-control form-control-sm" required>
                    </div>
                </div>
            </div>

            <hr class="hr">

            <div class="table-responsive">
                <table class="table table-sm ">
                    <thead>
                        <tr>
                            <th scope="col">Travel From</th>
                            <th scope="col">Travel To</th>
                            <th scope="col">Transport</th>
                            <th scope="col">Amount</th>
                            <th scope="col">Modify</th>
                            <th scope="col">Remarks</th>
                            <th scope="col"><a class="btn-add-exp" href="javascript:void(0)" onclick="addTravel()">Add</a></th>
                        </tr>
                    </thead>
                    <tbody class="travel-row">
                        <tr>
                            <td><input type="text" name="travel_from[]" class="form-control form-control-sm" placeholder="Travel From" required></td>
                            <td><input type="text" name="travel_to[]" class="form-control form-control-sm" placeholder="Travel To" required></td>

                            <td>
                                <select name="transport[]" class="form-control form-control-sm">
                                    <option value="Bus">Bus</option>
                                    <option value="Rickshaw">Rickshaw</option>
                                    <option value="CNG">CNG</option>
                                    <option value="Uber/Pathao">Uber/Pathao</option>
                                    <option value="Train">Train</option>
                                    <option value="Boat">Boat</option>
                                    <option value="Others">Others</option>
                                </select>
                            </td>

                            <td><input type="number" step="0.01" name="amount[]" class="form-control form-control-sm" placeholder="Amount (Tk)" required></td>
                            <td><input type="number" step="0.01" name="modified_amount[]" class="form-control form-control-sm" placeholder="Modified Amount"></td>
                            <td><input type="text" name="remarks[]" class="form-control form-control-sm" placeholder="Remarks"></td>
                            <td>Fixed</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Hr Remarks <span class="text-danger">*</span></label>
                        <textarea name="hr_remarks" class="form-control form-control-sm" required></textarea>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>File <span class="text-danger">*</span></label>
                        <input type="file" name="file" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.gif,.pdf" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="pull-right" style="margin-top: 7px; margin-bottom: 20px;">
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<script>
    function addTravel() {
        const html = `
            <tr>
                <td><input type="text" name="travel_from[]" class="form-control form-control-sm" placeholder="Travel From" required></td>
                <td><input type="text" name="travel_to[]" class="form-control form-control-sm" placeholder="Travel To" required></td>

                <td>
                    <select name="transport[]" class="form-control form-control-sm">
                        <option value="Bus">Bus</option>
                        <option value="Rickshaw">Rickshaw</option>
                        <option value="CNG">CNG</option>
                        <option value="Uber/Pathao">Uber/Pathao</option>
                        <option value="Train">Train</option>
                        <option value="Boat">Boat</option>
                        <option value="Others">Others</option>
                    </select>
                </td>

                <td><input type="number" step="0.01" name="amount[]" class="form-control form-control-sm" placeholder="Amount (Tk)" required></td>
                <td><input type="number" step="0.01" name="modified_amount[]" class="form-control form-control-sm" placeholder="Modified Amount"></td>
                <td><input type="text" name="remarks[]" class="form-control form-control-sm" placeholder="Remarks"></td>
                <td><button type="button" class="btn btn-sm btn-danger btn-circle" onclick="removeRow(this)"><i class="fa fa-times"></i></button></td>
            </tr>
        `;
        document.querySelector('.travel-row').insertAdjacentHTML('beforeend', html);
    }

    function removeRow(btn) {
        if(confirm('Remove this expense line?')) {
            btn.closest('tr').remove();
        }
    }
</script>

<script>
    $(document).ready(function () {
        setTimeout(function () {
            $('.alert').fadeOut('slow');
        }, 5000); // 5000ms = 5 seconds
    });
</script>
