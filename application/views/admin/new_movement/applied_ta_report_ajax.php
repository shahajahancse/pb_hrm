<div class="table-responsive">
    <?php $this->load->model('New_movement_model'); ?>
    <?php if(!empty($reports)) { ?>
        <?php  foreach ($reports as $key => $main) { ?>
            <?php
                $serial = 1;  // global counter
                $grand_apply_ta = 0;
                $grand_modify_ta = 0;
                $emp_id = array($main->employee_id);
                $values = $this->New_movement_model->get_report_ta($start_date,$end_date,$emp_id,$status);
            ?>
            <table class="table table-bordered table-sm compact-table">
                <!-- HEADER -->
                <thead>
                    <tr>
                        <th colspan="17" style="background:#e8e8e8; color:blue; font-size:18px;">
                            Name : <?= $main->first_name . ' ' . $main->last_name ?>
                        </th>
                    </tr>

                    <tr>
                        <th>Sl</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>End Time</th>
                        <th>Travel Remark</th>
                        <th>Type</th>
                        <th>From Location</th>
                        <th>To Location</th>
                        <th>Transport</th>
                        <th>Applied TA</th>
                        <th>Approved TA</th>
                        <th>TA Note</th>
                        <th>Meeting Purpose</th>
                        <th>Hr Remarks</th>
                        <th>Admin Remarks</th>
                        <th>Status</th>
                        <th style="width: 7%">Action</th>
                    </tr>
                </thead>

                <?php foreach ($values as $m => $value): ?>
                <tbody>
                    <?php
                        $records = $this->New_movement_model->single_ta_travel($value->id);
                        // Total rowspan calculate
                        $totalRows = 0;
                        foreach ($records as $r){
                            $tt = $this->New_movement_model->single_travel_expense($r->id);
                            $totalRows += max(count($tt),1);
                        }
                        $printedStatus = false;
                    ?>
                    <?php foreach($records as $row): ?>
                        <?php
                            $travels = $this->New_movement_model->single_travel_expense($row->id);
                            if(empty($travels)){
                                $travels = [null];
                            }
                            $rowspan = count($travels);
                        ?>

                        <?php foreach($travels as $i => $travel): ?>
                            <tr>
                                <?php if($i==0): ?>
                                    <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                        <?= $serial++ ?>
                                    </td>

                                    <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                        <?= date('d-m-Y',strtotime($row->created_at)) ?>
                                    </td>

                                    <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                        <?= date('h:i A',strtotime($row->start_time)) ?>
                                    </td>

                                    <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                        <?= date('h:i A',strtotime($row->end_time)) ?>
                                    </td>

                                    <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                        <?= $row->notes ?>
                                    </td>

                                    <?php if ($value->type == 2) { ?>
                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <?php if (!empty($value->start_photo)) {
                                                $file = 'uploads/movements/'. $value->start_photo;
                                            ?>
                                                <a href="<?= base_url($file) ?>" download="<?= basename($file) ?>">
                                                    Manual
                                                </a>
                                            <?php } else { ?>
                                                Manual
                                            <?php } ?>
                                        </td>

                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <span> <?= $row->from_location ?> </span>
                                        </td>

                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <span> <?= $row->to_location ?> </span>
                                        </td>
                                    <?php } else { ?>
                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <?= 'Online' ?>
                                        </td>

                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <span class="location-text"
                                                data-lat="<?= $row->start_lat ?>"
                                                data-lng="<?= $row->start_lng ?>">
                                                Loading...
                                            </span>
                                        </td>

                                        <td rowspan="<?= $rowspan ?>" style="vertical-align:middle">
                                            <span class="location-text"
                                                data-lat="<?= $row->end_lat ?>"
                                                data-lng="<?= $row->end_lng ?>">
                                                Loading...
                                            </span>
                                        </td>
                                    <?php } ?>
                                <?php endif; ?>

                                <td>
                                    <?= $travel ? $travel->transport_type : '' ?>
                                </td>
                                <td>
                                    <?= $travel ? $travel->amount : '' ?>
                                </td>
                                <td>
                                    <?= $travel ? $travel->approve_amount : '' ?>
                                </td>
                                <td>
                                    <?= $travel ? $travel->note : '' ?>
                                </td>

                                <?php
                                    if($travel){
                                        $grand_apply_ta += $travel->amount;
                                        $grand_modify_ta += $travel->approve_amount;
                                    }
                                ?>

                                <?php if(!$printedStatus): ?>

                                <?php
                                    if ($value->ta_status == 'paid'){
                                        $t_status='Approved';
                                    } elseif($value->ta_status=='approved'){
                                        $t_status='First Approved';
                                    } else {
                                        $t_status=$value->ta_status;
                                    }
                                ?>


                                <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                    <?= $value->purpose ?>
                                </td>
                                <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                    <?= $value->hr_note ?>
                                </td>
                                <td rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                    <?= $value->ta_admin_note ?>
                                </td>
                                <td class="status" rowspan="<?= $totalRows ?>" style="vertical-align:middle">
                                    <?= $t_status ?>
                                </td>
                                <td rowspan="<?= $totalRows ?>" style="vertical-align:middle;width:7%;">
                                    <div class="btn-group">
                                        <?php if($value->ta_status!='handed_over'): ?>
                                        <button class="btn btn-info btn-sm" onclick="edit_ta_amt(this,<?= $value->id ?>)"> Edit </button>
                                        <?php endif; ?>

                                        <br><br>

                                        <div class="dropdown">
                                            <button class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown"> Status </button>

                                            <ul class="dropdown-menu">
                                                <?php if(!in_array($user['role_id'], [2,7])): ?>
                                                <li> <a onclick="ta_status_change(<?= $value->id ?>,'approved',this)">
                                                Forward </a>
                                                </li>
                                                <?php endif; ?>

                                                <?php if(in_array($user['role_id'], [1, 2,7])): ?>
                                                    <li> <a onclick="ta_status_change(<?= $value->id ?>,'paid',this)"> Approved </a> </li>

                                                    <li> <a onclick="ta_handover_petty(<?= $value->id ?>,'handed_over',this)"> Handed Over </a> </li>

                                                    <!-- <li> <a onclick="ta_status_change(<?= $value->id ?>,'handed_over',this)"> Handed Over </a> </li> -->
                                                <?php endif; ?>

                                                <?php if(!in_array($user['role_id'], [2,7])): ?>
                                                <li> <a onclick="ta_status_change(<?= $value->id ?>,'rejected',this)"> Rejected </a>
                                                </li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </td>

                                <?php $printedStatus=true; ?>

                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
                <?php endforeach; ?>
                <tfoot>
                    <tr style="background:#e8e8e8;">
                        <th colspan="9">Total TA: </th>
                        <th ><?= $grand_apply_ta ?></th>
                        <th ><?= $grand_modify_ta ?></th>
                        <th colspan="6"></th>
                    </tr>
                </tfoot>
            </table>
        <?php } ?>
    <?php } else {
        echo '<h4 class="text-center text-danger"> No Record Found </h4>';
    } ?>
</div>
