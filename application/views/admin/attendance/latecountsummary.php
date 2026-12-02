<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel"
    xmlns="http://www.w3.org/TR/REC-html40">

<body>
    <?php
        $filename = "Late_summary_$first_date.xls";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        // Start output
        echo "<h3>Mysoft Heaven (BD) Ltd</h3>";
        echo "<h4>Late Summary Report</h4>";
        echo "<h6> From". date('d-m-Y', strtotime($first_date)) ." to ". date('d-m-Y', strtotime($second_date)) ."</h6>";
    ?>

    <style>
        th {
            text-align: left;
        }
    </style>

    <table border='1'>
        <tr style="text-align: left; ">
            <th>SL</th>
            <th>Employee Name</th>
            <th>Total (Late) (Deduct)</th>
            <th>D.Days</th>
            <th>Hr Comments</th>
            <th>Manager Comments</th>
        </tr>
        <?php foreach ($late_details as $key => $d) {
            $deducted_days = ($d->total_late >= 3) ? floor($d->total_late / 3) : 0;
            $t_late_time = $d->total_late_time;
            $hours = floor($t_late_time / 60);
            $minutes = $t_late_time % 60;
        ?>

            <tr style="background-color: #e8e8e8">
                <td><?= $key + 1 ?></td>
                <td> <?= $d->first_name . ' ' . $d->last_name ?> </td>
                <td> <?= '('. ($d->total_late) .') ('. $deducted_days .')' ?> </td>
                <td> <?= sprintf('%02d:%02d', $hours, $minutes) ?> </td>
                <td></td>
                <td></td>
            </tr>

            <!-- <tr style="text-align: left; ">
                <th>#.</th>
                <th>Date</th>
                <th>In Time</th>
                <th>Late Time</th>
                <th colspan="2"></th>
            </tr> -->

            <?php
                $this->db->select('attendance_date, clock_in, late_time, comment');
                $this->db->where("attendance_date BETWEEN '$first_date' AND '$second_date'");
                $this->db->where('employee_id', $d->emp_id);
                $this->db->where('late_status', 1);
                $this->db->order_by('attendance_date', 'asc');
                $details = $this->db->get('xin_attendance_time')->result();
                $i = 1;
            ?>

            <?php foreach ($details as $k => $value) { ?>
                <tr>
                    <td> #.<?= $i++ ?> </td>
                    <td style="mso-number-format:'\@';">
                        <?= date('d-m-Y', strtotime($value->attendance_date)) ?>
                    </td>
                    <td> <?= date('h:i A', strtotime($value->clock_in)) ?> </td>
                    <td> <?= $value->late_time ?> </td>
                    <td colspan="2"> </td>
                </tr>
            <?php } ?>
        <?php } ?>
    </table>
</body>

<?php exit; // important to prevent CI view rendering ?>
