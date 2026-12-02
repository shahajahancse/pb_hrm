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
        <?php echo form_open('admin/timesheet/bill_requisition_add', $attributes, $hidden);?>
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


<div class=" <?php echo $get_animate;?>" style="width:300px">
    <?php if($this->session->flashdata('success')):?>
        <div class="alert alert-success flash_message" style="text-align: center;padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('success');?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('delete')):?>
        <div class="alert alert-danger flash_message" style="text-align: center;padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('delete');?>
        </div>
    <?php endif; ?>

    <?php if($this->session->flashdata('error')):?>
        <div class="alert alert-error flash_message"  style="text-align: center;padding: 10px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('error');?>
        </div>
    <?php endif; ?>
</div>

<?php
    $this->db->select('b.*, p.title')->join('xin_payment_out_purpose p', 'p.id = b.type');
    $this->db->where('b.user_id',$session['user_id'])->order_by('b.id','desc');
    $values = $this->db->limit(10)->get('bill_requisition b')->result();
?>

<div class="card  animated fadeInLeft">
    <div class="card-header">
        <h4 class="card-title">Bill Requisition List</h4>
    </div>
    <div class="card-body">
        <div class="box_datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="phone_bill">
                <thead>
                    <tr>
                        <th>Sl.</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Minutes</th>
                        <th>Packages</th>
                        <th>App. Amount</th>
                        <th>Apply Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Admin Remarks</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($values as $i => $row){ ?>
                        <tr>
                            <td><?php echo $i+1; ?></td>
                            <td style="cursor: pointer; color: blue" title="<?php echo $row->mobile_no; ?>" ><?php echo $row->title; ?></td>
                            <td><?php echo $row->amount; ?></td>
                            <td><?php echo $row->minutes; ?></td>
                            <td><?php echo $row->packages; ?></td>
                            <td><?php echo $row->approved_amount; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->created_at)); ?></td>
                            <td>
                                <?php if($row->status == 1){ ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php }elseif($row->status == 2){ ?>
                                    <span class="badge badge-success">Approved</span>
                                <?php }elseif($row->status == 3){ ?>
                                    <span class="badge badge-danger">Rejected</span>
                                <?php } elseif($row->status == 4){ ?>
                                    <span class="badge badge-info">Paid</span>
                                <?php } else { ?>
                                    <span class="badge badge-warning">First Approve</span>
                                <?php } ?>
                            </td>
                            <td><?php echo $row->remarks; ?></td>
                            <td><?php echo $row->hr_remarks; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        function hideFlashMessages() {
            $(".flash_message").hide("slow");
        }
        setTimeout(hideFlashMessages, 1000);
    });
</script>
