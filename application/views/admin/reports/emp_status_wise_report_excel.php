<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php
            $filename = "Employee_Status_Wise_$first_date.xls";
            header('Content-Type: application/vnd.ms-excel'); // Mime type
            header('Content-Disposition: attachment;filename="' . $filename . '"'); // Tell the browser the file name
            header('Cache-Control: max-age=0'); // No cache
        ?>
    </head>

    <body>
        <link rel="stylesheet"
            href="<?php echo base_url();?>skin/hrsale_assets/theme_assets/bower_components/bootstrap/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="<?php echo base_url();?>skin/hrsale_assets/css/hrsale/xin_hrsale_custom.css">

        <style type="text/css">
            .box-tools {
                margin-right: -5px !important;
            }
            .mymorji{
                display: flex;
                flex-direction: column;
                gap: 11px;
            }

            table thead tr th {
                font-size: 12px;
                padding: 3px !important;
            }

            table tbody tr td {
                font-size: 12px;
                padding: 3px !important;
            }

            @media print {
                .box-tools {
                    margin-right: -5px !important;
                }

                table thead tr th {
                    font-size: 12px;
                    padding: 3px !important;
                }

                table tbody tr td {
                    font-size: 14px;
                    padding: 3px !important;
                }

                body {
                    zoom: 80% !important;
                }
            }
        </style>

        <!-- heeading -->
        <div style="text-align: center;">
            <?php  $this->load->view('admin/head_bangla'); ?>
            <h4> Employee Status Wise Report </h4>
            <span> Effetive Date : <?php echo date('d-m-Y', strtotime($first_date)); ?></span>
        </div>

        <!-- body -->
        <div class="container mymorji">
            <!-- Regular Employee List -->
            <table class="col-md-12" border="1" cellspacing="0">
                <thead>
                    <tr>
                        <th colspan="8">
                            <h3> Regular Employee List </h3>
                        </th>
                    </tr>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Designation Name</th>
                        <th>Date of Joining</th>
                        <th>Job Duration</th>
                        <th>Bank Account</th>
                        <th>Salary</th>
                        <th>Bonus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $this->db->select('
                            em.*,
                            bank.account_number,
                            d.designation_name,
                        ');
                        $this->db->from('xin_employees em');
                        $this->db->join('xin_designations d','d.designation_id = em.designation_id','left');
                        $this->db->join('xin_employee_bankaccount bank','bank.employee_id = em.user_id','left');
                        $this->db->where('em.status', 1);
                        $this->db->where('em.user_role_id', 3);
                        $this->db->order_by('em.date_of_joining', 'ASC');
                        $employee=$this->db->get()->result();
                    ?>
                    <?php foreach ($employee as $key => $value) { ?>
                        <tr>
                            <td><?= $key+1 ?></td>
                            <td><?= $value->first_name." ".$value->last_name ?></td>
                            <td><?= $value->designation_name ?></td>
                            <td><?= $value->date_of_joining ?></td>
                            <?php
                                $date1 = $first_date;
                                $date2 = $value->date_of_joining;
                                $diff = date_diff(date_create($date2), date_create($date1));
                                $duration = $diff->format("%y years %m months %d days");
                            ?>
                            <td><?= $duration ?></td>
                            <td><?= $value->account_number ?></td>
                            <td><?= $value->salary ?></td>
                            <td><?= $value->salary/2 ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Probation Employee List -->
            <table class="col-md-12" border="1" cellspacing="0">
                <thead>
                    <tr>
                        <th colspan="8">
                            <h3>Probation Employee List</h3>
                        </th>
                    </tr>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Designation Name</th>
                        <th>Date of Joining</th>
                        <th>Job Duration</th>
                        <th>Bank Account</th>
                        <th>Salary</th>
                        <th>Bonus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $this->db->select('
                            em.*,
                            bank.account_number,
                            d.designation_name,
                        ');
                        $this->db->from('xin_employees em');
                        $this->db->join('xin_designations d','d.designation_id = em.designation_id','left');
                        $this->db->join('xin_employee_bankaccount bank','bank.employee_id = em.user_id','left');
                        $this->db->where('em.status', 5);
                        $this->db->where('em.user_role_id', 3);
                        $this->db->order_by('em.date_of_joining', 'ASC');
                        $employee=$this->db->get()->result();
                    ?>
                    <?php foreach ($employee as $key => $value) { ?>
                        <tr>
                            <td><?= $key+1 ?></td>
                            <td><?= $value->first_name." ".$value->last_name ?></td>
                            <td><?= $value->designation_name ?></td>
                            <td><?= $value->date_of_joining ?></td>
                            <?php
                            $date1 = $first_date;
                            $date2 = $value->date_of_joining;
                            $diff = date_diff(date_create($date2), date_create($date1));
                            $duration = $diff->format("%y years %m months %d days");
                            ?>
                            <td><?= $duration ?></td>
                            <td><?= $value->account_number ?></td>
                            <td><?= $value->salary ?></td>
                            <td><?= $value->salary/2 ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>

            <!-- Intern Employee List -->
            <table class="col-md-12" border="1" cellspacing="0">
                <thead>
                    <tr>
                        <th colspan="8">
                            <h3>Intern Employee List</h3>
                        </th>
                    </tr>
                    <tr>
                        <th>SL</th>
                        <th>Name</th>
                        <th>Designation Name</th>
                        <th>Date of Joining</th>
                        <th>Job Duration</th>
                        <th>Bank Account</th>
                        <th>Salary</th>
                        <th>Bonus</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $this->db->select('
                            em.*,
                            bank.account_number,
                            d.designation_name,
                        ');
                        $this->db->from('xin_employees em');
                        $this->db->join('xin_designations d','d.designation_id = em.designation_id','left');
                        $this->db->join('xin_employee_bankaccount bank','bank.employee_id = em.user_id','left');
                        $this->db->where('em.status', 4);
                        $this->db->where('em.user_role_id', 3);
                        $this->db->order_by('em.date_of_joining', 'ASC');
                        $employee=$this->db->get()->result();
                    ?>
                    <?php foreach ($employee as $key => $value) { ?>
                        <tr>
                            <td><?= $key+1 ?></td>
                            <td><?= $value->first_name." ".$value->last_name ?></td>
                            <td><?= $value->designation_name ?></td>
                            <td><?= $value->date_of_joining ?></td>
                            <?php
                            $date1 = $first_date;
                            $date2 = $value->date_of_joining;
                            $diff = date_diff(date_create($date2), date_create($date1));
                            $duration = $diff->format("%y years %m months %d days");
                            ?>
                            <td><?= $duration ?></td>
                            <td><?= $value->account_number ?></td>
                            <td><?= $value->salary ?></td>
                            <td><?= $value->salary/2 ?></td>
                        </tr>
                    <?php }  ?>
                </tbody>
            </table>
        </div>
    </body>
</html>























    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
        integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
        integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
        integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
    </script>
</body>

</html>
