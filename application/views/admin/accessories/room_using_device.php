<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
  /* ── Layout ── */
  .dnd-wrap { display: flex; gap: 20px; min-height: 75vh; }

  .dnd-panel {
    flex: 1;
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
    padding: 20px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    transition: box-shadow .25s;
  }
  .dnd-panel.dashed {
    box-shadow: 0 0 0 3px #5c7cfa, 0 4px 24px rgba(92,124,250,.2);
    background: #f5f7ff;
  }

  .dnd-panel h4 {
    font-size: 15px;
    font-weight: 700;
    color: #333;
    margin: 0 0 14px;
    letter-spacing: .3px;
  }

  .dnd-list {
    list-style: none;
    padding: 0;
    margin: 0;
    flex: 1;
    overflow-y: auto;
    scroll-behavior: smooth;
  }

  /* scrollbar */
  .dnd-list::-webkit-scrollbar { width: 5px; }
  .dnd-list::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
  .dnd-list::-webkit-scrollbar-thumb { background: #c0c0c0; border-radius: 10px; }

  /* ── Cards ── */
  .dnd-card {
    background: #f8f9fc;
    border: 1px solid #e8eaf0;
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 8px;
    cursor: grab;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    user-select: none;
    animation: fadeIn .2s ease;
    transition: transform .15s, box-shadow .15s, opacity .15s;
  }
  .dnd-card:active { cursor: grabbing; }
  .dnd-card:hover  { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,.1); }
  .dnd-card.hold   { box-shadow: 0 8px 24px rgba(92,124,250,.3); border-color: #5c7cfa; }
  .dnd-card.hide   { opacity: 0; transform: scale(.95); }
  .dnd-card.being-saved { opacity: .5; pointer-events: none; }

  /* Room-side card (no drag) */
  .dnd-card.room-card { cursor: default; background: #eef7ff; border-color: #b3d9f8; }

  .dnd-card .info h5 {
    margin: 0 0 3px;
    font-size: 14px;
    font-weight: 700;
    color: #222;
  }
  .dnd-card .info h6 {
    margin: 0;
    font-size: 12px;
    color: #777;
  }

  .remove-btn {
    flex-shrink: 0;
    background: #ff5252;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s, transform .15s;
  }
  .remove-btn:hover { background: #f44336; transform: scale(1.05); }

  /* ── Controls ── */
  .dnd-controls { margin-bottom: 12px; }
  .dnd-controls select,
  .dnd-controls input {
    width: 100%;
    padding: 8px 12px;
    border: 1px solid #dde1f0;
    border-radius: 8px;
    font-size: 13px;
    background: #fafbff;
    transition: border-color .2s, box-shadow .2s;
    margin-bottom: 8px;
  }
  .dnd-controls select:focus,
  .dnd-controls input:focus {
    outline: none;
    border-color: #5c7cfa;
    box-shadow: 0 0 0 3px rgba(92,124,250,.15);
  }


  /* ── Empty state ── */
  .empty-state {
    text-align: center;
    color: #bbb;
    padding: 40px 0;
    font-size: 13px;
    animation: fadeIn .3s;
  }

  /* ── Loading spinner ── */
  .list-loading { text-align: center; padding: 30px 0; color: #aaa; font-size: 12px; }
  .spinner {
    display: inline-block;
    width: 22px; height: 22px;
    border: 3px solid #e0e0e0;
    border-top-color: #5c7cfa;
    border-radius: 50%;
    animation: spin .6s linear infinite;
    margin-bottom: 6px;
  }

  /* ── Toast ── */
  #dnd-toast {
    position: fixed;
    bottom: 24px; right: 24px;
    background: #333;
    color: #fff;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 500;
    opacity: 0;
    pointer-events: none;
    transform: translateY(12px);
    transition: opacity .25s, transform .25s;
    z-index: 9999;
    max-width: 280px;
  }
  #dnd-toast.show { opacity: 1; transform: translateY(0); }
  #dnd-toast.success { background: #2e7d32; }
  #dnd-toast.error   { background: #c62828; }

  /* ── Header with manage link ── */
  .panel-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 16px;
  }
  .manage-rooms-link {
    font-size: 12px;
    color: #5c7cfa;
    text-decoration: none;
    font-weight: 600;
    padding: 4px 10px;
    border: 1px solid #5c7cfa;
    border-radius: 6px;
    transition: all .2s;
  }
  .manage-rooms-link:hover {
    background: #5c7cfa;
    color: #fff;
    text-decoration: none;
  }

  @keyframes fadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }
  @keyframes spin   { to { transform: rotate(360deg); } }
</style>

<div class="panel-header-row">
  <div>
    <h4 style="margin:0; font-size:18px; font-weight:700; color:#333;">
      🏢 Room Device Assignment
    </h4>
    <p style="color:#888; font-size:12px; margin:4px 0 0;">
      Assign stored devices to rooms / labs. Drag &amp; drop or click to assign.
    </p>
  </div>
  <a href="<?= site_url('admin/accessories/room_list') ?>" class="manage-rooms-link">
    <i class="fa fa-building"></i> Manage Rooms
  </a>
</div>

<div class="dnd-wrap">

  <!-- LEFT PANEL: Room Device List -->
  <div class="dnd-panel" id="room_list_panel" data-who="room_list">
    <h4>🏢 Room Device List</h4>
    <div class="dnd-controls">
      <select id="room_id" class="form-control">
        <option value="">— Select Room —</option>
        <?php
          $rooms = $this->db->where('status', 1)->order_by('room_name', 'ASC')->get('rooms')->result();
          foreach ($rooms as $r):
        ?>
          <option value="<?= $r->id ?>"><?= htmlspecialchars($r->room_name) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <ul class="dnd-list" id="room_device_list">
      <li class="empty-state">← Select a room to view its devices</li>
    </ul>
  </div>

  <!-- RIGHT PANEL: Stored Devices -->
  <div class="dnd-panel" id="stored_device_panel" data-who="stored_list">
    <h4>📦 Stored Device List</h4>
    <div class="dnd-controls">
      <select id="cat_id" class="form-control">
        <option value="">— Filter by Category —</option>
        <?php
          $categories = $this->db->where('status', 1)->get('product_accessory_categories')->result();
          foreach ($categories as $c):
        ?>
          <option value="<?= $c->id ?>"><?= htmlspecialchars($c->cat_name) ?></option>
        <?php endforeach; ?>
      </select>
      <input type="text" id="search_device" class="form-control" placeholder="🔍  Search device…">
    </div>
    <ul class="dnd-list" id="stored_device_list">
      <li class="empty-state">← Select a category or search to browse available devices</li>
    </ul>
  </div>

</div>

<div id="dnd-toast"></div>

<script>
(function () {
  'use strict';

  var roomXhr = null, catXhr = null, updateXhr = null;

  // ── Toast ──
  var toastTimer;
  function toast(msg, type) {
    var el = document.getElementById('dnd-toast');
    clearTimeout(toastTimer);
    el.textContent = msg;
    el.className = 'show ' + (type || '');
    toastTimer = setTimeout(function () { el.className = ''; }, 3000);
  }

  // ── Helpers ──
  function loadingHTML()  { return '<li class="list-loading"><div class="spinner"></div><br>Loading…</li>'; }
  function emptyHTML(msg) { return '<li class="empty-state">' + msg + '</li>'; }

  function deviceCard(el, isRoom) {
    var label = 'MHL-' + el.cat_short_name + '-' + el.device_name_id;
    var removeBtn = isRoom
      ? '<button class="remove-btn" onclick="removeRoomDevice(' + el.product_id + ', this)">✕ Remove</button>'
      : '';
    return '<li class="dnd-card ' + (isRoom ? 'room-card' : '') + '" ' +
           (isRoom ? '' : 'draggable="true" ') +
           'data-id="' + el.product_id + '">' +
           '<div class="info"><h5>' + label + '</h5><h6>' + el.cat_name +
           (el.model_name ? ' · ' + el.model_name : '') + '</h6></div>' +
           removeBtn +
           '</li>';
  }

  // ── Load room devices ──
  function loadRoomDevices(roomId) {
    var list = document.getElementById('room_device_list');
    if (!roomId) {
      list.innerHTML = emptyHTML('← Select a room to view its devices');
      return;
    }
    list.innerHTML = loadingHTML();


    if (roomXhr) roomXhr.abort();
    roomXhr = $.ajax({
      type: 'POST',
      url:  '<?= site_url("admin/accessories/get_room_device_list") ?>',
      data: { room_id: roomId },
      success: function (raw) {
        var data = JSON.parse(raw);
        // document.getElementById('room_device_count').textContent = data.length;
        if (!data.length) {
          list.innerHTML = emptyHTML('No devices in this room — drag one from the right');
          return;
        }
        list.innerHTML = data.map(function (el) { return deviceCard(el, true); }).join('');
      },
      error: function (x) {
        if (x.statusText !== 'abort') toast('Failed to load room devices', 'error');
      }
    });
  }

  // ── Load stored devices (not assigned anywhere) ──
  function loadStoredDevices(catId) {
    var list = document.getElementById('stored_device_list');
    var term = document.getElementById('search_device').value.trim();

    if (!catId && !term) {
      list.innerHTML = emptyHTML('← Select a category or search to browse available devices');
      return;
    }
    list.innerHTML = loadingHTML();

    if (catXhr) catXhr.abort();
    catXhr = $.ajax({
      type: 'POST',
      url:  '<?= site_url("admin/accessories/get_available_devices_for_room") ?>',
      data: { cat_id: catId, search: term },
      success: function (raw) {
        var data = JSON.parse(raw);
        if (!data.length) { list.innerHTML = emptyHTML('No available devices found'); return; }
        list.innerHTML = data.map(function (el) { return deviceCard(el, false); }).join('');
        applySearch();
      },
      error: function (x) {
        if (x.statusText !== 'abort') toast('Failed to load stored devices', 'error');
      }
    });
  }

  // ── Remove device from room ──
  window.removeRoomDevice = function (deviceId, btn) {
    var card = btn.closest('.dnd-card');
    card.classList.add('being-saved');
    $.ajax({
      type: 'POST',
      url:  '<?= site_url("admin/accessories/remove_room_device") ?>',
      data: { device_id: deviceId },
      success: function () {
        card.style.transition = 'opacity .2s, transform .2s';
        card.style.opacity    = '0';
        card.style.transform  = 'scale(.95)';
        setTimeout(function () {
          card.remove();
          // Update count
          // var cnt = document.getElementById('room_device_count');
          // cnt.textContent = Math.max(0, parseInt(cnt.textContent) - 1);
          var list = document.getElementById('room_device_list');
          if (!list.querySelector('.dnd-card')) {
            list.innerHTML = emptyHTML('No devices in this room — drag one from the right');
          }
          // Return to stored list
          loadStoredDevices(document.getElementById('cat_id').value);
          toast('Device removed from room', 'success');
        }, 200);
      },
      error: function () {
        card.classList.remove('being-saved');
        toast('Remove failed — please try again', 'error');
      }
    });
  };

  // ── Drag events on stored panel ──
  var storedPanel = document.getElementById('stored_device_panel');

  storedPanel.addEventListener('dragstart', function (e) {
    var card = e.target.closest('.dnd-card:not(.room-card)');
    if (!card) return;
    localStorage.setItem('dnd_room_id', card.dataset.id);
    card.classList.add('hold');
    requestAnimationFrame(function () { card.classList.add('hide'); });
  });

  storedPanel.addEventListener('dragend', function (e) {
    var card = e.target.closest('.dnd-card');
    if (card) card.classList.remove('hold', 'hide');
  });

  // ── Drop targets ──
  document.querySelectorAll('.dnd-panel').forEach(function (panel) {
    panel.addEventListener('dragover',  function (e) { e.preventDefault(); });
    panel.addEventListener('dragenter', function (e) { e.preventDefault(); panel.classList.add('dashed'); });
    panel.addEventListener('dragleave', function (e) {
      if (!panel.contains(e.relatedTarget)) panel.classList.remove('dashed');
    });
    panel.addEventListener('drop', function (e) {
      e.preventDefault();
      panel.classList.remove('dashed');
      var card = document.querySelector('.dnd-card.hold');
      if (!card) return;
      card.classList.remove('hold', 'hide');

      if (panel.dataset.who === 'room_list') {
        // Assign to room
        var roomId   = document.getElementById('room_id').value;
        if (!roomId) {
          toast('Please select a room first', 'error');
          return;
        }
        var deviceId = localStorage.getItem('dnd_room_id');

        // Optimistic UI
        card.classList.add('room-card');
        card.removeAttribute('draggable');
        card.style.cursor = 'default';
        var oldBtn = card.querySelector('.remove-btn');
        if (oldBtn) oldBtn.remove();
        var removeBtn = document.createElement('button');
        removeBtn.className   = 'remove-btn';
        removeBtn.textContent = '✕ Remove';
        removeBtn.setAttribute('onclick', 'removeRoomDevice(' + card.dataset.id + ', this)');
        card.appendChild(removeBtn);

        var roomList  = document.getElementById('room_device_list');
        var emptyEl   = roomList.querySelector('.empty-state');
        if (emptyEl) emptyEl.remove();
        roomList.appendChild(card);

        // Update count optimistically
        // var cnt = document.getElementById('room_device_count');
        // cnt.textContent = parseInt(cnt.textContent) + 1;
        // document.getElementById('room_info_bar').classList.add('show');

        // AJAX save
        card.classList.add('being-saved');
        if (updateXhr) updateXhr.abort();
        updateXhr = $.ajax({
          type: 'POST',
          url:  '<?= site_url("admin/accessories/assign_room_device") ?>',
          data: { room_id: roomId, device_id: deviceId },
          success: function () {
            card.classList.remove('being-saved');
            localStorage.removeItem('dnd_room_id');
            toast('Device assigned to room ✓', 'success');
            // If stored list now empty
            var sl = document.getElementById('stored_device_list');
            if (!sl.querySelector('.dnd-card')) sl.innerHTML = emptyHTML('No available devices');
          },
          error: function (x) {
            if (x.statusText === 'abort') return;
            // Rollback
            card.classList.remove('being-saved', 'room-card');
            card.setAttribute('draggable', 'true');
            card.style.cursor = '';
            var addedBtn = card.querySelector('.remove-btn');
            if (addedBtn) addedBtn.remove();
            document.getElementById('stored_device_list').appendChild(card);
            // cnt.textContent = Math.max(0, parseInt(cnt.textContent) - 1);
            toast('Failed to save — reverted', 'error');
          }
        });

      } else {
        // Dropped back to stored — reload
        loadStoredDevices(document.getElementById('cat_id').value);
      }
    });
  });

  // ── Dropdown change ──
  document.getElementById('room_id').addEventListener('change', function () {
    loadRoomDevices(this.value);
  });
  document.getElementById('cat_id').addEventListener('change', function () {
    loadStoredDevices(this.value);
  });

  // ── Debounced search ──
  function applySearch() {
    var term = document.getElementById('search_device').value.toLowerCase().trim();
    document.querySelectorAll('#stored_device_list .dnd-card').forEach(function (li) {
      li.style.display = li.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  }

  var searchDebounce;
  document.getElementById('search_device').addEventListener('input', function () {
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(function () {
      loadStoredDevices(document.getElementById('cat_id').value);
    }, 350);
  });

  // ── Select2 ──
  $(document).ready(function () {
    $('#room_id, #cat_id').select2({ width: '100%' });

    $('#room_id').on('select2:select', function () {
      loadRoomDevices($(this).val());
    });
    $('#cat_id').on('select2:select', function () {
      loadStoredDevices($(this).val());
    });

    // Pre-select room from URL param
    var urlParams = new URLSearchParams(window.location.search);
    var preRoom   = urlParams.get('room_id');
    if (preRoom) {
      $('#room_id').val(preRoom).trigger('change.select2');
      loadRoomDevices(preRoom);
    }
  });

})();
</script>
