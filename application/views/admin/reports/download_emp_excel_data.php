<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">

<body>
    <?php
        $filename = "Employee Data.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        echo "<h3>Mysoft Heaven (BD) Ltd <br> Employee Data </h3>";
    ?>

    <style>
        th {
            text-align: left;
        }
    </style>

    <?php foreach ($results as $key => $d) { ?>
        <?php
            $this->db->select('incre.*, deo.department_name as old_dept, den.department_name as new_dept, deso.designation_name as old_desig, desn.designation_name as new_desig');
            $this->db->from('xin_employee_incre_prob as incre');
            $this->db->join('xin_departments as deo', 'deo.department_id = incre.old_dept_id', 'left');
            $this->db->join('xin_departments as den', 'den.department_id = incre.new_dept_id', 'left');
            $this->db->join('xin_designations as deso', 'deso.designation_id = incre.old_desig_id', 'left');
            $this->db->join('xin_designations as desn', 'desn.designation_id = incre.new_desig_id', 'left');
            $incres = $this->db->where('incre.emp_id', $d->emp_id)->get()->result();
        ?>
        <table border='1'>
            <tbody>
                <tr style="background: #e8e8e8">
                    <td>Name </td>
                    <th colspan="3" style="color: blue;">
                        <?php echo $d->first_name . ' ' . $d->last_name; ?>
                    </th>
                    <td>Joining Date </td>
                    <th colspan="3" style="color: blue;">
                        <?= date('d-m-Y', strtotime($d->date_of_joining)); ?>
                    </th>
                    <td>Designation </td>
                    <th colspan="3" style="color: blue;">
                        <?= $d->designation_name ?>
                    </th>
                </tr>

                <tr>
                    <th>Sl</th>
                    <th>Type</th>
                    <th>Old Department</th>
                    <th>New Department</th>
                    <th>Old Designation</th>
                    <th>New Designation</th>
                    <th>Effective Date</th>
                    <th>End Date</th>
                    <th>Old Salary</th>
                    <th>Increment</th>
                    <th>New Salary</th>
                    <th>Remarks</th>
                </tr>

                <?php if (!empty($incres)) { ?>
                    <?php foreach ($incres as $key => $inc) { ?>
                        <?php
                            if ($inc->status == 1) {
                                $type = 'Probation to Regular';
                            } elseif ($inc->status == 2) {
                                $type = 'Increment';
                            } elseif ($inc->status == 3) {
                                $type = 'Promotion';
                            } elseif ($inc->status == 4) {
                                $type = 'Intern to Probation';
                            } elseif ($inc->status == 5) {
                                $type = 'Intern to Regular';
                            } else {
                                $type = 'Salary Review';
                            }
                        ?>
                        <tr>
                            <td><?= $key + 1 ?></td>
                            <td><?= $type ?></td>
                            <td><?= $inc->old_dept ?></td>
                            <td><?= $inc->new_dept ?></td>
                            <td><?= $inc->old_desig ?></td>
                            <td><?= $inc->new_desig ?></td>
                            <td><?= date('d-m-Y', strtotime($inc->effective_date)) ?></td>
                            <td><?= date('d-m-Y', strtotime($inc->end_date)) ?></td>
                            <td><?= $inc->old_salary ?></td>
                            <td><?= $inc->new_salary - $inc->old_salary ?></td>
                            <td><?= $inc->new_salary ?></td>
                            <td><?= $inc->remark ?></td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="12" style="text-align: center;">No Data Found</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    <?php } ?>
</body>

<?php exit; // important to prevent CI view rendering ?>
