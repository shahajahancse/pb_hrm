<style>
    .error-border {
        border: 2px solid red;
    }

    td {
        text-transform: capitalize;
    }

    #loading {
        visibility: hidden;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 3;
        background-color: rgba(255, 255, 255, 0.8);
    }

    #loading img {
        position: absolute;
        top: 50%;
        left: 50%;
    }
</style>

<div id="loading">
    <img src="<?php echo base_url()?>skin/hrsale_assets/img/loding.gif">
</div>

<?php if ($this->session->flashdata('error')) { ?>
    <div class="alert alert-danger" id="error-alert">
        <?php echo $this->session->flashdata('error'); ?>
    </div>
    <script>
        setTimeout(function() {
            $("#error-alert").fadeOut('slow');
        }, 4000);
    </script>
<?php } ?>

<?php if ($this->session->flashdata('message')) { ?>
    <div class="alert alert-success" id="success-alert">
        <?php echo $this->session->flashdata('message'); ?>
    </div>
    <script>
        setTimeout(function() {
            $("#success-alert").fadeOut('slow');
        }, 4000);
    </script>
<?php } ?>

<?php $session = $this->session->userdata('username'); ?>

<!-- Modal -->
<div id="snackoffmodal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Snack Off</h4>
            </div>
            <div class="modal-body">
                <form id="snack-form">
                    <?php
                        $today = date('Y-m-d');
                        $last_4_days = date('Y-m-d', strtotime('-4 days'));
                    ?>
                    <div class="form-group">
                        <span style="font-size: 16px;font-weight: bold;">Date</span>
                        <?php if($session['role_id'] == 1 || $session['role_id'] == 2 ) { ?>
                            <input type="date" id="off_snack_date" style="width:100%; border-radius:5px;" value="<?= $today; ?>">
                        <?php } else { ?>
                            <input type="date" id="off_snack_date" style="width:100%; border-radius:5px;" value="<?= $today; ?>" min="<?= $last_4_days; ?>" max="<?= $today; ?>">
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <span style="font-size: 16px;font-weight: bold;">Reason</span>
                        <textarea id="reason" style="width: 100%; border-radius: 5px;" rows="2" required></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <a class="btn btn-primary" id="submit-btn">Submit</a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?= form_open(current_url(), array('id' => 'dateForm')); ?>
    <?php if (!empty($is_settled)): ?>
        <div class="alert alert-danger" style="margin: 15px 29px 0 29px; font-weight: bold; border-radius: 5px;">
            <i class="fa fa-lock"></i> Final snack payment process already completed up to <?= date('d-m-Y', strtotime($last_paid_to_date)) ?>. Data for this date is locked and cannot be added or updated.
        </div>
    <?php endif; ?>
    <?php if($session['role_id'] == 1 || $session['role_id'] == 2 ){?>
        <div style="float: left;margin-left: 29px;margin-top: 22px;">
            <?php if(!isset($if_eidit) || $if_eidit != 1) { ?>
            <label for="date" style="font-size: 15px; font-weight: bold; color: #333; margin-bottom: 0;"> Enter Date <span class="badge" style="background:#0288d1; font-size:11px; margin-left:4px; vertical-align: middle;"><?= date('l', strtotime(isset($date) ? $date : date('Y-m-d'))) ?></span></label>
            <input type="date" id="dateoff" onchange="submitForm()" name="date" value="<?= isset($date) ? $date : date('Y-m-d'); ?>" style="border-radius: 5px;"  >
            <?php } else { ?>
            <label for="date" style="font-size: 15px; font-weight: bold; color: #333; margin-bottom: 0;"> Date <span class="badge" style="background:#0288d1; font-size:11px; margin-left:4px; vertical-align: middle;"><?= date('l, d-m-Y', strtotime(isset($date) ? $date : date('Y-m-d'))) ?></span></label>
            <input type="hidden" id="dateoff" name="date" value="<?= isset($date) ? $date : date('Y-m-d'); ?>">
            <?php } ?>
        </div>
    <?php }else{?>
        <input type="hidden" id="dateoff" name="date" value="<?= isset($date) ? $date : date('Y-m-d'); ?>">
    <?php } ?>
    <input type='hidden' id="ischange" name="change" value=0>
    <input type='hidden' id="emp_meal_id" name="emp_meal_id" value="<?= isset($emp_meal_id) ? $emp_meal_id : '' ?>">
    <p style="margin: 25px -23px 0px 14px;padding: 0;display: inline-block;float: left;font-weight: bold;font-size: 15px;color: #333;">Total Snack</p>
    <input style="float: left;margin-left: 29px;margin-top: 22px;width: 61px;text-align: center;border-radius: 3px;" type="number" id="summeale" value="0">
    <p style="margin: 25px -23px 0px 14px;padding: 0;display: inline-block;float: left;font-weight: bold;font-size: 15px;color: #333;">Rate</p>
    <?php 
    $user_info_auth = isset($user_info_auth) ? $user_info_auth : $this->Xin_model->read_user_info($session['user_id']);
    $role_id_auth = isset($user_info_auth[0]->user_role_id) ? (int)$user_info_auth[0]->user_role_id : (isset($session['role_id']) ? (int)$session['role_id'] : 0);
    $is_admin = isset($is_admin) ? $is_admin : ($role_id_auth == 1);
    ?>
    <input style="float: left;margin-left: 29px;margin-top: 22px;width: 70px;text-align: center;border-radius: 3px;<?= empty($is_admin) ? 'background-color: #eee; cursor: not-allowed;' : '' ?>" type="number" step="0.01" min="0" id="rate" name="rate" value="<?= (isset($rate) && (float)$rate > 0) ? $rate : '15' ?>" <?= empty($is_admin) ? 'readonly title="Only Admin can edit rate"' : '' ?>>
    <?php if (!empty($is_settled)): ?>
        <button type="button" class="btn btn-default" style="float: right; cursor: not-allowed; opacity: 0.6;" disabled title="Payment finalized"><i class="fa fa-lock"></i> Snack Off</button>
    <?php else: ?>
        <button type="button" class="btn btn-info" data-toggle="modal" style="float: right;" data-target="#snackoffmodal">Snack Off</button>
    <?php endif; ?>

    <?php $this->load->model("Snack_curd_model"); ?>

    <table class="table table-hover" style="text-align-last: center;">
        <thead>
            <tr>
                <th scope="col">SL</th>
                <th scope="col">Name</th>
                <th scope="col">P.Status</th>
                <th scope="col">M.Amount</th>
                <th scope="col">Comment</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sl = 1;
            $has_present_emp = false;
            if (!empty($results)) {
                foreach ($results as $key => $raw) { 
                    $p_st = strtolower(trim((string)$raw->p_stutus));
                    $zero_status = ['leave', 'hleave', 'holiday', 'off day', 'absent'];
                    $is_zero_status = in_array($p_st, $zero_status) || stripos((string)$raw->p_stutus, 'leave') !== false;

                    // Absent and leave employee akhane asbe na (unless previously saved meal > 0)
                    if ($is_zero_status && empty($raw->meal_amount)) {
                        continue;
                    }
                    $has_present_emp = true;
            ?>

                <?php
                    $ss=$this->db->where('employee_id',$raw->emp_id)->where('date',$date)->get('xin_employee_move_register')->row();
                ?>

                <?php
                    $tr_color = '';
                    $emp_comm = isset($raw->comment) ? $raw->comment : '';
                ?>

                <tr style="<?= $tr_color ?>">
                    <input type="hidden" name="empid[]" value="<?= $raw->emp_id ?>">
                    <input type="hidden" name="p_status[]" value="<?= $raw->p_stutus ?>">
                    <th scope="row"><?= $sl++ ?></th>
                    <td><?=  $raw->first_name .' '. $raw->last_name; ?></td>
                    <?php
                        $pay_status='';
                        $emp_data = $this->Snack_curd_model->get_payment_status($raw->emp_id, $date);
                        if ($emp_data == 0) {
                            $pay_status='<span style="color:red;">Not Paid</span>';
                        }
                    ?>

                    <?php
                        $set = 0;
                        $onOff = '';
                        $offMeal = 0;
                        $meal_amount = isset($raw->meal_amount) ? $raw->meal_amount : '';
                        if (isset($raw->today_snackOff) && $raw->today_snackOff == 1 && empty($meal_amount)) {
                            $set = 0;
                            $onOff = '<span style="color:red;">(Snack Off)</span>';
                        } else if (!empty($meal_amount) && isset($raw->today_snackOff) && $raw->today_snackOff == 1) {
                            $snackData = $this->Snack_curd_model->getOnOffMeal($raw->emp_id, $date);
                            $set = $raw->meal_amount;
                            $onOff = '<span style="color:#0a1f95;">(Force Snack On)</span>';
                        } else {
                            $snackData = $this->Snack_curd_model->getOnOffMeal($raw->emp_id, $date);
                            if ($snackData['status'] == 1) {
                                $offMeal = $snackData['meal_qty'];
                                $onOff = '<span style="color:red;">(Extra Snack  '. $offMeal .')</span>';
                            }

                            if ($is_zero_status) {
                                $set = 0 + $offMeal;
                            } else {
                                if ($meal_amount !== '' && $meal_amount !== null) {
                                    $set = $raw->meal_amount;
                                } else {
                                    $set = 1 + $offMeal;
                                }
                            }
                        }

                        $meeting = '';
                        if (!empty($ss)) {
                            $meeting = '<span style="color:red;">(Meeting)</span>';
                        }
                    ?>
                    <td><?= $raw->p_stutus ?> <?= $onOff ?> <?= $meeting ?></td>

                    <td>
                        <?= $pay_status ?>
                        <input max="10" min="0" type="number" onchange="summeal()"
                        <?= ($raw->p_stutus == 'Present' || $raw->p_stutus == '1') ? 'class="all_meal activmeal"'  : 'class="activmeal"'; ?>
                        name="m_amount[]" value="<?= $set; ?>" style="width: 83px;">
                    </td>
                    <td><input type="text" name="comment[]" value="<?= $emp_comm ?>"></td>
                </tr>
            <?php 
                } 
            }
            if (!$has_present_emp) { ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: #888; padding: 15px; font-style: italic;">
                        No present employee found for this date.
                    </td>
                </tr>
            <?php } ?>
            <tr>
                <td colspan="5">
                    <p style="font-size: 18px; color: black; background-color: aquamarine;">Guest</p>
                </td>
            </tr>
            <tr>
                <th scope="row">1</th>
                <td>Guest</td>
                <td>-</td>

                <td>
                    <input type="number" name="guest" min="0" id="guest-input" onchange="summeal()" class="activmeal"
                        value="<?= isset($guest->guest_m) ? $guest->guest_m : '0'; ?>" style="width: 83px;">
                </td>
                <td>
                    <input type="text" name="guest_comment" id="guest-comment" value="<?= isset($guest->guest_ref_comment) ? $guest->guest_ref_comment : ''; ?>">
                </td>
            </tr>
        </tbody>
    </table>

    <div class="form-group">
        <label>Comment</label><br>
        <span id="is_requard" style="color: red;display: none;"> Comment is required</span>
        <textarea name="bigcomment" class="form-control" id="bigcomment"
            rows="3"><?= isset($guest->bigcomment) ? $guest->bigcomment : ''; ?></textarea>
    </div>
    <div class="row">
        <div class="col-md-12">
            <?php if (!empty($is_settled)): ?>
                <button type="button" class="btn btn-danger pull-right" disabled title="Payment finalized" style="cursor: not-allowed; opacity: 0.7;">
                    <i class="fa fa-lock"></i> Locked (Payment Finalized)
                </button>
            <?php else: ?>
                <input type="submit" value="Save" class="btn btn-primary pull-right">
            <?php endif; ?>
        </div>
    </div>
<?= form_close(); ?>

<script>
    function submitForm() {
        $('#ischange').val(1);
        $('#dateForm').trigger('submit');
    }

    $(document).ready(function () {
        $('#dateForm').on('submit', function (e) {
            var ischange = $('#ischange').val();
            if (ischange == 1) {
                return true;
            }
            e.preventDefault();
            var form = this;
            var emp_meal_id = $('#emp_meal_id').val();
            var date = $('#dateoff').val();
            var total_meal = $('#summeale').val();

            validate_employee_snack(emp_meal_id, date, total_meal)
            .done(function (res) {
                if (res.status == false) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: res.message
                    });
                    return;
                }
                form.submit();
            })
            .fail(function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Validation failed'
                });
            });
        });
    });

    function validate_employee_snack(emp_meal_id, date, total_meal) {
        var url = '<?= base_url('/admin/snack_curd/validate_employee_snack')?>';
        return $.ajax({
            url: url,
            type: 'POST',
            dataType: 'json',
            data: {
                emp_meal_id: emp_meal_id,
                date: date,
                total_meal: total_meal
            }
        });
    }
</script>

<script>
    $(document).ready(function() {
        $('#submit-btn').click(function() {
            var reason = $('#reason').val();
            if (reason !== '') {
                $('#snackoffmodal').hide();
                document.getElementById("loading").style.visibility = "visible";
                var reasonValue = document.getElementById('reason').value;
                var dateoffValue = document.getElementById('off_snack_date').value;
                var url = '<?= base_url('admin/snack_curd/snack_off') ?>';
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        reason: reasonValue,
                        dateoff: dateoffValue
                    },
                    success: function(response) {
                        document.getElementById("loading").style.visibility = "hidden";
                        if (typeof showSuccessAlert === 'function') {
                            showSuccessAlert('Success');
                        }
                        window.location.href = "<?= base_url('admin/snack_curd/today_snack') ?>";
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                        document.getElementById("loading").style.visibility = "hidden";
                    }
                });
            } else {
                $('#reason').addClass('error-border');
            }
        });

        $('#reason').focus(function() {
            $(this).removeClass('error-border');
        });
    });
</script>

<script>
    const guestInput = document.getElementById('guest-input');
    const guestCommentInput = document.getElementById('guest-comment');
    if (guestInput && guestCommentInput) {
        guestInput.addEventListener('input', () => {
            if (guestInput.value > 0) {
                guestCommentInput.required = true;
            } else {
                guestCommentInput.required = false;
            }
        });
    }
</script>

<script>
    function summeal() {
        var elements = document.getElementsByClassName("activmeal");
        var all_meal = 0;

        for (var i = 0; i < elements.length; i++) {
            var val = parseFloat(elements[i].value);
            if (!isNaN(val)) {
                all_meal += val;
            }
        }

        document.getElementById('summeale').value = all_meal;
    }

    $(document).ready(function() {
        summeal();
    });
</script>
