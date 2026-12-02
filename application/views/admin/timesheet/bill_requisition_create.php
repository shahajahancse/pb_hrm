<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
    .custom-sm-input {
        width: 150px; /* Adjust the width as needed */
    }
    .badge-danger {
        background-color: #dc3545;
        color: #fff;
    }

    .badge-success {
        background-color: #28a745;
        color: #fff;
    }

    .badge-info {
        background-color: #17a2b8;
        color: #fff;
    }

    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }
</style>

<!-- bill form -->
<div class="card  animated fadeInLeft">
    <div class="card-body">
        <h4>Bill Requisition Form</h4><hr>
        <?php $attributes = array('id' => 'product-form', 'autocomplete' => 'off', 'class' => 'm-b-1 add');?>
        <?php $hidden = array('user_id' => $session['user_id']);?>
        <?php echo form_open('admin/timesheet/bill_requisition_create', $attributes, $hidden);?>
            <div class="col-md-3">
                <label> Type <span class="text-danger">*</span> </label>
                <select name="type" class="form-control" required>
                    <option value="">Select Type</option>
                    <?php foreach($results as $type) { ?>
                    <option value="<?php echo $type->id;?>"><?php echo $type->title;?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2">
                <label>Mobile No.</label>
                <input type="mobile_no" name="mobile_no" class="form-control" placeholder="Enter Mobile">
            </div>
            <div class="col-md-2">
                <label>Amount <span class="text-danger">*</span></label>
                <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
            </div>
            <div class="col-md-4">
                <label>Remarks <span class="text-danger">*</span> </label>
                <textarea name="remarks" class="form-control" rows="2" placeholder="Enter Remarks" required></textarea>
            </div>
            <div class="form-group mx-1">
                <button type="submit" class="btn btn-primary" style="margin-top:23px">Submit</button>
            </div>
        <?php echo form_close(); ?>
    </div><br>
</div>
