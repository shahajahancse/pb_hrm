<!DOCTYPE html>
<html>
<head>
	<title><?= $title ?></title>
	<!-- Standard Bootstrap 3/4 CSS (using the project's existing CSS if possible, but adding basic one) -->
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
	<style type="text/css">
		@media print {
			.no-print { display: none; }
		}
		body { padding: 20px; background-color: #f8f9fa; }
		.report-header { text-align: center; margin-bottom: 30px; }
		.table { background-color: #fff; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
		.table thead th { background-color: #98c0eaff; color: white; border-color: #007bff; vertical-align: middle; text-align: center; }
		.badge-status { padding: 5px 10px; border-radius: 4px; font-size: 12px; }
	</style>
</head>
<body>

<div class="container-fluid">
	<div class="report-header">
		<h2>Advanced Salary Report</h2>
		<p><strong>Date:</strong> <?= date('d M Y', strtotime($first_date)) ?> to <?= date('d M Y', strtotime($second_date)) ?></p>
		<!-- <button onclick="window.print()" class="btn btn-sm btn-outline-primary no-print">Print Report</button> -->
	</div>

	<div class="table-responsive">
		<table class="table table-bordered table-striped table-hover">
			<thead>
				<tr>
					<th>Sl.</th>
					<!-- <th>Employee ID</th> -->
					<th>Name</th>
					<!-- <th>Department</th> -->
					<th>Designation</th>
					<!-- <th>Type</th> -->
					<th>Amount</th>
					<th>Received Date</th>
					<th>Instalment</th>
					<th>Deduct Month</th>
					<th> Remarks </th>
					<th>Status</th>
				</tr>
			</thead>
			<tbody>
				<?php if(!empty($results)): ?>
					<?php $i=1; foreach($results as $row): ?>
					<tr>
						<td class="text-center"><?= $i++ ?></td>
						<!-- <td class="text-center">< ?= $row->emp_code ?></td> -->
						<td><?= $row->first_name . ' ' . $row->last_name ?></td>
						<!-- <td>< ?= $row->department_name ?></td> -->
						<td><?= $row->designation_name ?></td>
						<!-- <td class="text-center">< ?= ($row->type == 2) ? 'Other' : 'Advanced' ?></td> -->
						<td class="text-right"><?= number_format($row->total_approved_amount, 2) ?></td>
						<td class="text-center"><?= ($row->probable_pay) ? date('d-m-Y', strtotime($row->probable_pay)) : '-' ?></td>
						<td class="text-center"><?= $row->total_instalment ?></td>
						<td class="text-center"><?= date('M Y', strtotime($row->effective_month)) ?></td>
						<td class="text-center"><?= $row->reason ?></td>

						<td class="text-center">
							<?php
								if($row->status == 1) echo '<span class="badge badge-secondary">Draft</span>';
								else if($row->status == 2) echo '<span class="badge badge-warning">Pending</span>';
								else if($row->status == 3) echo '<span class="badge badge-primary">First Level</span>';
								else if($row->status == 4) echo '<span class="badge badge-success">Approved</span>';
								else if($row->status == 5) echo '<span class="badge badge-danger">Rejected</span>';
								else echo '<span class="badge badge-success">Paid</span>';
							?>
						</td>
					</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="10" class="text-center text-danger">No records found for the selected criteria.</td>
					</tr>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</div>

</body>
</html>
