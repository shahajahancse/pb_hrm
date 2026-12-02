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
        /* set z-index higher than other elements */
        background-color: rgba(255, 255, 255, 0.8);
        /* semi-transparent background */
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

<?php $session = $this->session->userdata('username'); ?>


<!-- Modal -->
<div id="lunchoffmodal" class="modal fade" role="dialog">
    <div class="modal-dialog">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Lunch Off</h4>
            </div>
            <div class="modal-body">
                <form id="lunch-form">
                    <?php
                        $today = date('Y-m-d');
                        $last_4_days = date('Y-m-d', strtotime('-4 days'));
                    ?>
                    <div class="form-group">
                        <span style="font-size: 16px;font-weight: bold;">Date</span>
                        <?php if($session['role_id'] == 1 || $session['role_id'] == 2 ) { ?>
                            <!-- Admin: সব date select করতে পারবে -->
                            <input type="date" id="off_lunch_date" style="width:100%; border-radius:5px;" value="<?= $today; ?>">
                        <?php } else { ?>
                            <!-- User: শুধুমাত্র আজ থেকে আগের ৪ দিন -->
                            <input type="date" id="off_lunch_date" style="width:100%; border-radius:5px;" value="<?= $today; ?>" min="<?= $last_4_days; ?>" max="<?= $today; ?>">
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
    <h3 style="float: left;">Today Lunch</h3>
    <?php if($session['role_id'] == 1 || $session['role_id'] == 2 ){?>
        <div style="float: left;margin-left: 29px;margin-top: 22px;">
            <?php if($if_eidit != 1) { ?>
            <label for="date" style="font-size: 15px; font-weight: bold; color: #333; margin-bottom: 0;"> Enter Date</label>
            <input type="date" id="dateoff" onchange="submitForm()" name="date" value="<?= isset($date) ? $date : date('Y-m-d'); ?>" style="border-radius: 5px;"  >
            <?php } ?>
            <input type='hidden' id="ischange" name="change" value=0>
            <input type='hidden' id="emp_meal_id" name="emp_meal_id" value="<?= isset($emp_meal_id) ? $emp_meal_id : '' ?>">
        </div>
    <?php }else{?>
        <input type="hidden" id="dateoff" name="date" value="<?= isset($date) ? $date : date('Y-m-d'); ?>">
    <?php } ?>
    <p style="margin: 25px -23px 0px 14px;padding: 0;display: inline-block;float: left;font-weight: bold;font-size: 15px;color: #333;">Total Meal</p>
    <input style="float: left;margin-left: 29px;margin-top: 22px;width: 61px;text-align: center;border-radius: 3px;" type="number" id="summeale" value="0">
    <button type="button" class="btn btn-info" data-toggle="modal" style="float: right;" data-target="#lunchoffmodal">Lunch Off</button>

    <?php $this->load->model("Lunch_model"); ?>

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
            <?php $st = true; ?>
            <?php foreach ($results as $key => $raw) { ?>
                <?php if ($st == true && strtolower(trim((string)$raw->p_stutus)) != 'present') { ?>
                    <tr>
                        <td colspan="5">
                            <p style="font-size: 18px; color: black; background-color: aquamarine;">Absent</p>
                        </td>
                    </tr>
                <?php $st = false; }  ?>

                <?php
                    $ss=$this->db->where('employee_id',$raw->emp_id)->where('date',$date)->get('xin_employee_move_register')->row();
                ?>

                <?php
                    $tr_color = '';
                    $cdate = date('N', strtotime($date));
                    $emp_comm = isset($raw->comment) ? $raw->comment : '';

                    if (in_array($raw->emp_id, [11, 37, 135]) && ($cdate == 4 || $cdate == 7) && $emp_comm == '') {
                        $tr_color = "color:red !important;";
                        $emp_comm = "No chicken, plain rice + fish";
                    }

                    if (($raw->emp_id == 46) && ($cdate == 1 || $cdate == 7) && $emp_comm == '') {
                        $tr_color = "color:red !important;";
                        $emp_comm = "No Beef & Chicken";
                    }

                    if (($raw->emp_id == 86) && ($cdate == 3) && $emp_comm == '') {
                        $tr_color = "color:red !important;";
                        $emp_comm = "No fish, Others Carry";
                    }
                ?>

                <tr style="<?= $tr_color ?>">
                    <input type="hidden" name="empid[]" value="<?= $raw->emp_id ?>">
                    <input type="hidden" name="p_status[]" value="<?= $raw->p_stutus ?>">
                    <th scope="row"><?= $key + 1 ?></th>
                    <td><?=  $raw->first_name .' '. $raw->last_name; ?></td>
                    <?php
                        $pay_status='';
                        $emp_data = $this->Lunch_model->get_payment_status($raw->emp_id, $date);
                        if ($emp_data == 0) {
                            $pay_status='<span style="color:red;">Not Paid</span>';
                        }
                    ?>

                    <?php
                        $set = 0;
                        $onOff = '';
                        $offMeal = 0;
                        $meal_amount = isset($raw->meal_amount) ? $raw->meal_amount : '';
                        if ($raw->today_lunchOff == 1 && empty($meal_amount)) {
                            $set = 0;
                            $onOff = '<span style="color:red;">(Lunch Off)</span>';
                        } else if (!empty($meal_amount) && $raw->today_lunchOff == 1) {
                            $lunchData = $this->Lunch_model->getOnOffMeal($raw->emp_id, $date);
                            $set = $raw->meal_amount;
                            $onOff = '<span style="color:#0a1f95;">(Force Lunch On)</span>';
                        } else {
                            $lunchData = $this->Lunch_model->getOnOffMeal($raw->emp_id, $date);
                            if ($lunchData['status'] == 1) {
                                $offMeal = $lunchData['meal_qty'];
                                $onOff = '<span style="color:red;">(Extra Lunch  '. $offMeal .')</span>';
                            }

                            if ($meal_amount !== '' && $meal_amount !== null) {
                                $set = $raw->meal_amount;
                            } else {
                                $zero_status = array('leave', 'hleave', 'holiday', 'off day', 'absent');
                                $is_zero_status = in_array(strtolower(trim((string)$raw->p_stutus)), $zero_status) || stripos((string)$raw->p_stutus, 'leave') !== false;

                                if ($is_zero_status) {
                                    $set = 0 + $offMeal;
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
                        <input max="1" min="0" type="number" onchange="summeal()"
                        <?= ($raw->p_stutus == 'Present')? 'class="all_meal activmeal"'  : 'class="activmeal"'; ?>
                        name="m_amount[]" value="<?= $set; ?>" style="width: 83px;">
                    </td>
                    <td><input type="text" name="comment[]" value="<?= $emp_comm ?>"></td>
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
            <input type="submit" value="Save" class="btn btn-primary pull-right">
        </div>
    </div>
<?= form_close(); ?>

<script>
    function submitForm() {
        $('#ischange').val(1);
        // trigger submit
        $('#dateForm').trigger('submit');
    }

    $(document).ready(function () {
        $('#dateForm').on('submit', function (e) {
            // date change submit হলে validation skip
            var ischange = $('#ischange').val();
            if (ischange == 1) {
                return true;
            }
            e.preventDefault();
            var form = this;
            var emp_meal_id = $('#emp_meal_id').val();
            var date = $('#dateoff').val();
            var total_meal = $('#summeale').val();

            validate_employee_meal(emp_meal_id, date, total_meal)
            .done(function (res) {
                if (res.status == false) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Warning',
                        text: res.message
                    });
                    return;
                }
                // actual submit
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

    function validate_employee_meal(emp_meal_id, date, total_meal) {
        var url = '<?= base_url('/admin/lunch/validate_employee_meal')?>';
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
                $('#lunchoffmodal').hide();
                document.getElementById("loading").style.visibility = "visible";
                var reasonValue = document.getElementById('reason').value;
                var dateoffValue = document.getElementById('off_lunch_date').value;
                var url = '<?= base_url('admin/lunch/lunch_off') ?>';
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        reason: reasonValue,
                        dateoff: dateoffValue
                    },
                    success: function(response) {
                        // Hide the modal
                        document.getElementById("loading").style.visibility = "hidden";
                        showSuccessAlert('Success')
                        window.location.href = "<?= base_url('admin/lunch/') ?>"
                    },
                    error: function(xhr, status, error) {
                        // Handle the error response from the server
                        console.error(error);
                        document.getElementById("loading").style.visibility = "hidden";
                    }
                });
            } else {
                // Add red border to the textarea
                $('#reason').addClass('error-border');
            }
        });

        // Remove red border when the textarea is focused
        $('#reason').focus(function() {
            $(this).removeClass('error-border');
        });
    });
</script>

<script>
    const guestInput = document.getElementById('guest-input');
    const guestCommentInput = document.getElementById('guest-comment');
    guestInput.addEventListener('input', () => {
        if (guestInput.value > 0) {
            guestCommentInput.required = true;
        } else {
            guestCommentInput.required = false;
        }
    });
</script>

<script>
    function summeal() {
        var elements = document.getElementsByClassName("activmeal");
        var all_meal = 0;

        for (var i = 0; i < elements.length; i++) {
            var elementData = parseFloat(elements[i].value);
            all_meal += elementData;
        }

        console.log(all_meal);
        document.getElementById('summeale').value = all_meal;
    }
</script>

<script>
    $(document).ready(function() {
        summeal()
    });
</script>
