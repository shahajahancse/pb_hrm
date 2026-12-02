
<style>
    body {
        font-family: 'Fira Mono', monospace;
    }

    .list-group>li:nth-child(5n+1) {
        border-top: 1px solid rgba(0, 0, 0, .125);
        border-top-left-radius: .25rem;
        border-top-right-radius: .25rem;
    }

    .list-group>li:nth-child(5n+0) {
        border-bottom-left-radius: .25rem;
        border-bottom-right-radius: .25rem;
    }

    .pagination-container {
        justify-content: right !important;
        display: flex !important;
    }
</style>
<!-- Bootstrap CSS -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;600;700&amp;display=swap">
<link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/css/lunch_emp_bill.css') ?>">
<link rel="stylesheet" href="<?= base_url('skin/hrsale_assets/css/emp_attandenc.css') ?>">

<!-- Flash Message -->
<div style="clear: both;">
    <?php if($this->session->flashdata('success')):?>
        <div class="alert alert-success" id="flash_message" style="text-align: center;padding: 6px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('success');?>
        </div>
    <?php endif; ?>
    <?php if($this->session->flashdata('error')):?>
        <div class="alert alert-danger" id="flash_message" style="text-align: center;padding: 6px;">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <?php echo $this->session->flashdata('error');?>
        </div>
    <?php endif; ?>
</div>

<div id="datatable" class="table-responsive">
    <table class="table table-striped" style="border-top: 1px solid #d6d2d2;">
        <thead>
            <tr>
                <th>Sl</th>
                <th>Employee Name</th>
                <th>Application Date</th>
                <th>Leave Type</th>
                <th>From</th>
                <th>To</th>
                <th>No of Days</th>
                <th>Reason</th>
                <th>Leader Comment</th>
                <th>Management Comment</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <!-- admin/timesheet/leave_details/id/$data->leave_id/ -->
            <?php foreach($alldata as $key => $data){ $leave_status = ''; ?>
            <?php
                if ($data->status == '1') {
                    $leave_status = 'Pending';
                } else if($data->status == '2'){
                    $leave_status = 'Approved';
                } else if($data->status == '3'){
                    $leave_status = 'Rejected';
                } else {
                    $leave_status = 'First Level Approval';
                }
            ?>
            <tr>
                <td><?= $key+1 ?></td>
                <td><?= $data->first_name.' '.$data->last_name ?></td>
                <td> <?php echo date('d-m-Y', strtotime($data->applied_on)); ?> </td>
                <td><?= ($data->leave_type_id == 1)? 'Casual Leave':'Medical Leave' ?></td>
                <td><?= ($data->from_date=='')? '-----' :date('d-M-Y',strtotime($data->from_date)) ?></td>
                <td><?= ($data->to_date=='')? '-----' :date('d-M-Y',strtotime($data->to_date)) ?></td>
                <td><?= $data->qty ?></td>
                <td><?= $data->reason ?></td>
                <td><?= $data->team_lead_comment ?></td>
                <td><?= $data->remarks ?></td>
                <td><?= $leave_status ?></td>
                <td>
                    <div class="btn-group" >
                    <button type="button" class="dropdown-toggle" data-toggle="dropdown" style="border: none; background: transparent;">
                        <span><i class="fa fa-ellipsis-v" aria-hidden="true"></i></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-right">
                        <li>
                        <a href="<?= base_url('admin/timesheet/leave_details/id/'.$data->leave_id.'/')?>">
                            <b class="text-success">Details</b> </a>
                        </li>
                        <?php if (in_array($data->status, [1, 4, 5])) { ?>
                        <li class="divider"></li>
                        <li class="">
                            <a onclick='modal_leave_data_ajax(<?php echo $data->leave_id ?>)'
                            data-target="#edit-leave-modal-data" data-toggle="modal"
                            style="cursor: pointer;" data-leave_id="<?php echo $data->leave_id ?>">
                                <b class="text-primary"> Comments </b>
                        </a>
                        </li>
                        <?php } ?>
                    </ul>
                    </div>

                </td>
            </tr>
            <?php  }?>

        </tbody>
    </table>
</div>

<script type="text/javascript" src="https://cdn.jsdelivr.net/gh/alfrcr/paginathing/dist/paginathing.min.js"></script>
