<?php
    $get_animate = $this->Xin_model->get_content_animate();
    $get_user_number = '';
    if($session['role_id'] == 3){
        $get_user_number = $this->db
            ->select('pa.device_name_id AS number')
            ->from('employee_using_device eud')->join('product_accessories pa', 'pa.id = eud.device_id')
            ->where('pa.cat_id', 19)->where('eud.user_id', $session['user_id'])->limit(1)->get()->row();
    }
?>


<style>
    .custom-sm-input {
        width: 150px; /* Adjust the width as needed */
    }
</style>

<?php if($session['role_id'] == 3 && !empty($get_user_number)){ ?>
    <div class="card  animated fadeInLeft">
        <div class="card-body">
            <h4>Mobile Bill Requisition Form</h4><hr>
            <?php $attributes = array('id' => 'product-form', 'autocomplete' => 'off', 'class' => 'm-b-1 add');?>
            <?php $hidden = array('user_id' => $session['user_id']);?>
            <?php echo form_open('admin/timesheet/mobile_bill', $attributes, $hidden);?>
                <div class="col-md-2">
                    <label> Mobile Number </label>
                    <input type="tel" name="phone_number" class="form-control" pattern="[0-9]{11}" placeholder="e.g., 012345678911" value="0<?php echo $session['role_id'] == 3 ? $get_user_number->number : '' ?>"  >
                </div>
                <div class="col-md-2">
                    <label>Amount</label>
                    <input type="number" name="amount" class="form-control" placeholder="Enter Amount" required>
                </div>
                <div class="col-md-6">
                    <label>Remarks</label>
                    <textarea name="remarks" class="form-control" rows="2" placeholder="Enter Remarks" required></textarea>
                </div>
                <div class="form-group mx-2">
                    <button type="submit" class="btn btn-primary" style="margin-top:23px">Submit</button>
                </div>
            <?php echo form_close(); ?>
        </div><br>
    </div>
<?php } else {
    redirect('admin/dashboard');
}
?>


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
    $this->db->select('*')->where('user_id',$session['user_id'])->order_by('id','desc');
    $result = $this->db->limit(10)->get('mobile_bill_requisition')->result();
?>

<div class="card  animated fadeInLeft">
    <div class="card-header">
        <h4 class="card-title">Mobile Bill Requisition List</h4>
    </div>
    <div class="card-body">
        <div class="box_datatable table-responsive">
            <table class="datatables-demo table table-striped table-bordered" id="phone_bill">
                <thead>
                    <tr>
                        <th>Sl.</th>
                        <th>Mobile Number</th>
                        <th>Amount</th>
                        <th>App. Amount</th>
                        <th>Apply Date</th>
                        <th>Status</th>
                        <th>Remarks</th>
                        <th>Admin Remarks</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($result as $i => $row){ ?>
                        <tr>
                            <td><?php echo $i+1; ?></td>
                            <td><?php echo $row->phone_number; ?></td>
                            <td><?php echo $row->amount; ?></td>
                            <td><?php echo $row->approved_amount; ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row->created_at)); ?></td>
                            <td>
                                <?php if($row->status == 1){ ?>
                                    <span class="badge badge-warning">Pending</span>
                                <?php }elseif($row->status == 2){ ?>
                                    <span class="badge badge-success">Approved</span>
                                <?php }elseif($row->status == 3){ ?>
                                    <span class="badge badge-danger">Rejected</span>
                                <?php } elseif($row->status == 4){ ?> ?>
                                    <span class="badge badge-success">Paid</span>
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
