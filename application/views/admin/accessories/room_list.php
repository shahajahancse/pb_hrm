<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
  .room-card {
    background:#fff;
    border-radius:12px;
    box-shadow:0 3px 15px rgba(0,0,0,.07);
    padding:20px 24px;
    margin-bottom:14px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    transition:box-shadow .2s;
  }
  .room-card:hover { box-shadow:0 6px 24px rgba(0,0,0,.12); }
  .room-badge {
    display:inline-block;
    background:#5c7cfa;
    color:#fff;
    border-radius:6px;
    padding:3px 10px;
    font-size:11px;
    font-weight:700;
    letter-spacing:.5px;
    margin-right:8px;
  }
  .room-name { font-size:15px; font-weight:700; color:#333; margin:0 0 3px; }
  .room-desc { font-size:12px; color:#999; margin:0; }
  .room-actions .btn { border-radius:7px; font-size:12px; padding:5px 12px; margin-left:6px; }
  .badge-status-1 { background:#28a745; }
  .badge-status-0 { background:#dc3545; }
  .add-room-btn { border-radius:8px; font-weight:600; letter-spacing:.3px; }
  .device-count-badge {
    display:inline-block;
    background:#17a2b8;
    color:#fff;
    border-radius:20px;
    padding:2px 10px;
    font-size:11px;
    font-weight:700;
    margin-left:8px;
  }
</style>

<div class="row">
  <div class="col-md-12">
    <div class="box box-primary">
      <div class="box-header with-border" style="display:flex;align-items:center;justify-content:space-between;">
        <h3 class="box-title"><i class="fa fa-building" style="color:#5c7cfa"></i> Room / Lab List</h3>
        <button class="btn btn-primary add-room-btn" data-toggle="modal" data-target="#addRoomModal">
          <i class="fa fa-plus-circle"></i> Add Room
        </button>
      </div>
      <div class="box-body">

        <?php if ($this->session->flashdata('success')): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?= $this->session->flashdata('success') ?>
          </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?= $this->session->flashdata('error') ?>
          </div>
        <?php endif; ?>

        <?php if (empty($rooms)): ?>
          <div class="text-center" style="padding:40px 0; color:#bbb;">
            <i class="fa fa-building" style="font-size:48px; opacity:.3; display:block; margin-bottom:12px;"></i>
            No rooms yet. Click "Add Room" to get started.
          </div>
        <?php else: ?>
          <?php foreach ($rooms as $room): ?>
            <?php
              // Count assigned devices
              $devCount = $this->db->where('room_id', $room->id)->count_all_results('room_devices');
            ?>
            <div class="room-card">
              <div style="flex:1;">
                <p class="room-name">
                  <span class="room-badge"><?= htmlspecialchars($room->room_code ?: 'ROOM') ?></span>
                  <?= htmlspecialchars($room->room_name) ?>
                  <span class="device-count-badge"><i class="fa fa-desktop"></i> <?= $devCount ?> devices</span>
                  <span class="label label-<?= $room->status ? 'success' : 'danger' ?>" style="margin-left:6px; border-radius:5px; padding:3px 8px; font-size:10px;">
                    <?= $room->status ? 'Active' : 'Inactive' ?>
                  </span>
                </p>
                <p class="room-desc"><?= htmlspecialchars($room->description ?: '—') ?></p>
              </div>
              <div class="room-actions">
                <button class="btn btn-sm btn-info"
                  onclick="editRoom(<?= $room->id ?>, '<?= addslashes($room->room_name) ?>', '<?= addslashes($room->room_code) ?>', '<?= addslashes($room->description) ?>', <?= $room->status ?>)">
                  <i class="fa fa-edit"></i> Edit
                </button>
                <a href="<?= site_url('admin/accessories/room_using_device?room_id=' . $room->id) ?>"
                   class="btn btn-sm btn-success">
                  <i class="fa fa-desktop"></i> Devices
                </a>
                <a href="<?= site_url('admin/accessories/delete_room/' . $room->id) ?>"
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this room? Assigned devices will be unassigned.')">
                  <i class="fa fa-trash"></i>
                </a>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="addRoomModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header" style="background:#5c7cfa; color:#fff; border-radius:8px 8px 0 0;">
        <button type="button" class="close" data-dismiss="modal" style="color:#fff; opacity:1;">&times;</button>
        <h4 class="modal-title"><i class="fa fa-plus-circle"></i> Add New Room</h4>
      </div>
      <form action="<?= site_url('admin/accessories/save_room') ?>" method="post">
        <input type="hidden" name="hidden_id" id="add_hidden_id" value="">
        <div class="modal-body">
          <div class="form-group">
            <label>Room Name <span class="text-danger">*</span></label>
            <input type="text" name="room_name" id="add_room_name" class="form-control" placeholder="e.g. Server Room" required>
          </div>
          <div class="form-group">
            <label>Room Code <small class="text-muted">(optional)</small></label>
            <input type="text" name="room_code" id="add_room_code" class="form-control" placeholder="e.g. SR-01">
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea name="description" id="add_description" class="form-control" rows="3" placeholder="Short description..."></textarea>
          </div>
          <div class="form-group">
            <label>Status</label>
            <select name="status" id="add_status" class="form-control">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Room</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function editRoom(id, name, code, desc, status) {
  document.getElementById('add_hidden_id').value  = id;
  document.getElementById('add_room_name').value  = name;
  document.getElementById('add_room_code').value  = code;
  document.getElementById('add_description').value = desc;
  document.getElementById('add_status').value      = status;
  document.querySelector('#addRoomModal .modal-title').innerHTML = '<i class="fa fa-edit"></i> Edit Room';
  $('#addRoomModal').modal('show');
}

// Reset modal title on close
$('#addRoomModal').on('hidden.bs.modal', function () {
  document.getElementById('add_hidden_id').value  = '';
  document.getElementById('add_room_name').value  = '';
  document.getElementById('add_room_code').value  = '';
  document.getElementById('add_description').value = '';
  document.getElementById('add_status').value      = '1';
  document.querySelector('#addRoomModal .modal-title').innerHTML = '<i class="fa fa-plus-circle"></i> Add New Room';
});
</script>
