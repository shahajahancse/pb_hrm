<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $get_animate = $this->Xin_model->get_content_animate(); ?>

<style>
  .doc-report-card {
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    padding: 20px;
    margin-bottom: 25px;
    border: 1px solid #e2e8f0;
  }
  .doc-filter-box {
    background: #f8fafc;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 18px;
    margin-bottom: 20px;
  }
  .doc-type-pill-nav {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
  }
  .doc-type-pill {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none !important;
    background: #e2e8f0;
    color: #475569;
    transition: all 0.2s ease-in-out;
  }
  .doc-type-pill:hover {
    background: #cbd5e1;
    color: #1e293b;
  }
  .doc-type-pill.active {
    background: #0284c7;
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.3);
  }
  .nav-tabs-custom > .nav-tabs > li.active > a {
    border-top-color: #0284c7;
    font-weight: 700;
    color: #0284c7;
  }
  .table-report th {
    background: #f1f5f9;
    color: #334155;
    font-size: 11.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .mode-badge-online {
    background-color: #dcfce7;
    color: #15803d;
    border: 1px solid #bbf7d0;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
  }
  .mode-badge-offline {
    background-color: #ffe4e6;
    color: #be123c;
    border: 1px solid #fecdd3;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    font-size: 11px;
  }
  .breadcrumbs-hr-top .breadcrumb { margin-bottom: 0px !important; padding-bottom: 4px !important; }
  .content { padding-top: 6px !important; }
</style>

<div class="container-fluid <?php echo $get_animate; ?>" style="margin-top: 0px; padding-top: 0px;">

  <!-- Top Title & Navigation Pills -->
  <div class="row" style="margin-bottom: 10px;">
    <div class="col-md-7">
      <h3 style="margin:0; font-weight:800; color:#0f172a;">
        <i class="fa fa-folder-open-o" style="color:#0284c7;"></i> Doc. Type Base Report: <span style="color:#0284c7;"><?php echo htmlspecialchars($doc_type_name); ?></span>
      </h3>
      <p style="margin:4px 0 0 0; color:#64748b; font-size:13px;">
        Filter proposals by published date range and employee assignment, categorized into Online and Offline tabs.
      </p>
    </div>
    <div class="col-md-5 text-right" style="margin-top: 5px;">
      <?php
        $export_query = http_build_query(array(
          'document_type' => $doc_type_name,
          'status'        => $status,
          'start_date'    => $start_date,
          'end_date'      => $end_date,
          'member_id'     => $member_id
        ));
      ?>
      <a href="<?php echo site_url('admin/doc_submission/export_csv?' . $export_query); ?>" class="btn btn-success btn-sm">
        <i class="fa fa-file-excel-o"></i> Export to Excel (CSV)
      </a>
      <button type="button" class="btn btn-default btn-sm" onclick="window.print();">
        <i class="fa fa-print"></i> Print
      </button>
    </div>
  </div>

  <!-- Quick Document Type Submenu Pills -->
  <div class="doc-type-pill-nav">
    <?php foreach ($type_map as $slug => $label): ?>
      <a href="<?php echo site_url('admin/doc_submission/doc_type_report/' . $slug); ?>" 
         class="doc-type-pill <?php echo ($doc_type_slug === $slug) ? 'active' : ''; ?>">
        <?php echo htmlspecialchars($label); ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Filter Form (POST Method, Dates, Status & Assigned Employee) -->
  <div class="doc-filter-box">
    <form method="post" action="<?php echo site_url('admin/doc_submission/doc_type_report/' . $doc_type_slug); ?>">
      <input type="hidden" name="page" id="report_page" value="<?php echo htmlspecialchars(isset($pagination['current_page']) ? $pagination['current_page'] : 1); ?>">
      <input type="hidden" name="per_page" id="report_per_page" value="<?php echo htmlspecialchars(isset($pagination['per_page']) ? $pagination['per_page'] : 10); ?>">
      <input type="hidden" name="tab" id="report_tab" value="<?php echo htmlspecialchars($active_tab); ?>">

      <div class="row">
        <div class="col-md-2">
          <label style="font-size:12px; font-weight:700; color:#334155;"><i class="fa fa-calendar"></i> FROM DATE</label>
          <input type="date" name="start_date" class="form-control input-sm" value="<?php echo htmlspecialchars($start_date ?: ''); ?>">
        </div>

        <div class="col-md-2">
          <label style="font-size:12px; font-weight:700; color:#334155;"><i class="fa fa-calendar"></i> TO DATE</label>
          <input type="date" name="end_date" class="form-control input-sm" value="<?php echo htmlspecialchars($end_date ?: ''); ?>">
        </div>

        <div class="col-md-3">
          <label style="font-size:12px; font-weight:700; color:#334155;"><i class="fa fa-info-circle"></i> STATUS</label>
          <select name="status" class="form-control input-sm">
            <option value="">-- All Statuses --</option>
            <?php
              $status_options = array('Draft', 'In Progress', 'Completed', 'Submitted', 'Won', 'Lost', 'Cancelled');
              foreach ($status_options as $st):
            ?>
              <option value="<?php echo $st; ?>" <?php echo ($status === $st) ? 'selected' : ''; ?>>
                <?php echo $st; ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-3">
          <label style="font-size:12px; font-weight:700; color:#334155;"><i class="fa fa-user"></i> ASSIGNED EMPLOYEE</label>
          <select name="member_id" class="form-control input-sm">
            <option value="">-- All Employees --</option>
            <?php if (!empty($employees)): foreach ($employees as $e): ?>
              <option value="<?php echo $e->user_id; ?>" <?php echo ($member_id == $e->user_id) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($e->first_name . ' ' . $e->last_name); ?>
              </option>
            <?php endforeach; endif; ?>
          </select>
        </div>

        <div class="col-md-2" style="margin-top:23px;">
          <div style="display: flex; gap: 6px;">
            <button type="submit" class="btn btn-primary btn-sm" style="flex: 1;" onclick="document.getElementById('report_page').value=1;"><i class="fa fa-filter"></i> Filter</button>
            <a href="<?php echo site_url('admin/doc_submission/doc_type_report/' . $doc_type_slug); ?>" class="btn btn-default btn-sm" style="flex: 1; text-align: center;">Reset</a>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- Three Tab Navigation (All, Online, Offline) -->
  <div class="nav-tabs-custom doc-report-card" style="padding: 10px;">
    <ul class="nav nav-tabs">
      <li class="<?php echo ($active_tab === 'all') ? 'active' : ''; ?>">
        <a href="#tab_all" data-toggle="tab" onclick="selectReportTab('all');">
          <i class="fa fa-list-alt"></i> All 
          <span class="badge bg-blue"><?php echo isset($pagination['count_all']) ? $pagination['count_all'] : count($all_proposals); ?></span>
        </a>
      </li>
      <li class="<?php echo ($active_tab === 'online') ? 'active' : ''; ?>">
        <a href="#tab_online" data-toggle="tab" onclick="selectReportTab('online');">
          <i class="fa fa-globe"></i> Online 
          <span class="badge bg-green"><?php echo isset($pagination['count_online']) ? $pagination['count_online'] : count($online_proposals); ?></span>
        </a>
      </li>
      <li class="<?php echo ($active_tab === 'offline') ? 'active' : ''; ?>">
        <a href="#tab_offline" data-toggle="tab" onclick="selectReportTab('offline');">
          <i class="fa fa-building-o"></i> Offline 
          <span class="badge bg-red"><?php echo isset($pagination['count_offline']) ? $pagination['count_offline'] : count($offline_proposals); ?></span>
        </a>
      </li>
    </ul>

    <div class="tab-content" style="padding-top: 15px;">
      
      <!-- TAB 1: ALL -->
      <div class="tab-pane <?php echo ($active_tab === 'all') ? 'active' : ''; ?>" id="tab_all">
        <?php $this->load->view('admin/doc_submission/doc_type_report_table', array('proposals' => $all_proposals, 'mode_name' => 'All', 'pagination' => $pagination)); ?>
      </div>

      <!-- TAB 2: ONLINE -->
      <div class="tab-pane <?php echo ($active_tab === 'online') ? 'active' : ''; ?>" id="tab_online">
        <?php $this->load->view('admin/doc_submission/doc_type_report_table', array('proposals' => $online_proposals, 'mode_name' => 'Online', 'pagination' => $pagination)); ?>
      </div>

      <!-- TAB 3: OFFLINE -->
      <div class="tab-pane <?php echo ($active_tab === 'offline') ? 'active' : ''; ?>" id="tab_offline">
        <?php $this->load->view('admin/doc_submission/doc_type_report_table', array('proposals' => $offline_proposals, 'mode_name' => 'Offline', 'pagination' => $pagination)); ?>
      </div>

    </div>
  </div>

</div>

<script>
function changeReportPage(p) {
  var pageElem = document.getElementById('report_page');
  if (pageElem) {
    pageElem.value = p;
    document.forms[0].submit();
  }
}
function changePerPage(l) {
  var perPageElem = document.getElementById('report_per_page');
  var pageElem = document.getElementById('report_page');
  if (perPageElem && pageElem) {
    perPageElem.value = l;
    pageElem.value = 1;
    document.forms[0].submit();
  }
}
function selectReportTab(t) {
  var tabElem = document.getElementById('report_tab');
  var pageElem = document.getElementById('report_page');
  if (tabElem && pageElem) {
    tabElem.value = t;
    pageElem.value = 1;
    document.forms[0].submit();
  }
}
</script>
