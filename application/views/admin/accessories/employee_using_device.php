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

  /* Employee-side card (no drag cursor) */
  .dnd-card.emp-card { cursor: default; background: #eef1ff; border-color: #c5cef8; }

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
  .empty-state svg { margin-bottom: 8px; opacity: .4; }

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

  @keyframes fadeIn { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }
  @keyframes spin   { to { transform: rotate(360deg); } }
</style>

<div class="dnd-wrap">

  <!-- Left: Employee Using Device -->
  <div class="dnd-panel" id="using_List" data-who="using_List">
    <h4>👤 Employee Using Device</h4>
    <div class="dnd-controls">
      <select id="employee_id" class="form-control">
        <option value="">— Select Employee —</option>
        <?php
        $employees = $this->db->where_in('user_role_id', [3,10])->where('is_active', 1)->get('xin_employees')->result();
        foreach ($employees as $v) { ?>
                <option value="<?= $v->user_id ?>"><?= $v->first_name . ' ' . $v->last_name ?></option>
        <?php } ?>
      </select>
    </div>
    <ul class="dnd-list" id="device_using_List">
      <li class="empty-state">← Select an employee to view their devices</li>
    </ul>
  </div>

  <!-- Right: Stored Devices -->
  <div class="dnd-panel" id="device_List_panel" data-who="device_List">
    <h4>📦 Stored Device</h4>
    <div class="dnd-controls">
      <select id="cat_id" class="form-control">
        <option value="">— Select Category —</option>
        <?php
        $categories = $this->db->where('status', 1)->get('product_accessory_categories')->result();
        foreach ($categories as $v) { ?>
                <option value="<?= $v->id ?>"><?= $v->cat_name ?></option>
        <?php } ?>
      </select>
      <input type="text" id="search_device" class="form-control" placeholder="🔍  Search by name or number…">
    </div>
    <ul class="dnd-list" id="device_List">
      <li class="empty-state">← Select a category to browse devices</li>
    </ul>
  </div>

</div>

<div id="dnd-toast"></div>

<script>
(function () {
  'use strict';

  // ── Abort controllers for in-flight AJAX ──
  var empXhr = null, catXhr = null, updateXhr = null;

  // ── Toast helper ──
  var toastTimer;
  function toast(msg, type) {
    var el = document.getElementById('dnd-toast');
    clearTimeout(toastTimer);
    el.textContent = msg;
    el.className = 'show ' + (type || '');
    toastTimer = setTimeout(function () { el.className = ''; }, 3000);
  }

  // ── Render helpers ──
  function loadingHTML() {
    return '<li class="list-loading"><div class="spinner"></div><br>Loading…</li>';
  }
  function emptyHTML(msg) {
    return '<li class="empty-state">' + msg + '</li>';
  }
  function deviceCard(el, isEmp) {
    var label = 'MHL-' + el.cat_short_name + '-' + el.device_name_id;
    var removeBtn = isEmp
      ? '<button class="remove-btn" onclick="removeDevice(' + el.product_id + ', this)">✕ Remove</button>'
      : '';
    return '<li class="dnd-card ' + (isEmp ? 'emp-card' : '') + '" ' +
           (isEmp ? '' : 'draggable="true" ') +
           'data-id="' + el.product_id + '">' +
           '<div class="info"><h5>' + label + '</h5><h6>' + el.cat_name + '</h6></div>' +
           removeBtn +
           '</li>';
  }

  // ── Load employee devices ──
  function loadEmployeeDevices(empId) {
    var list = document.getElementById('device_using_List');
    if (!empId) { list.innerHTML = emptyHTML('← Select an employee to view their devices'); return; }
    list.innerHTML = loadingHTML();
    if (empXhr) empXhr.abort();
    empXhr = $.ajax({
      type: 'POST',
      url: '<?= site_url("admin/accessories/employee_using_device_list") ?>',
      data: { employee_id: empId },
      success: function (raw) {
        var data = JSON.parse(raw);
        if (!data.length) { list.innerHTML = emptyHTML('No devices assigned yet — drag one here'); return; }
        list.innerHTML = data.map(function (el) { return deviceCard(el, true); }).join('');
      },
      error: function (x) { if (x.statusText !== 'abort') toast('Failed to load employee devices', 'error'); }
    });
  }

  // ── Load stored devices ──
  function loadStoredDevices(catId) {
    var list = document.getElementById('device_List');
    if (!catId) { list.innerHTML = emptyHTML('← Select a category to browse devices'); return; }
    list.innerHTML = loadingHTML();
    if (catXhr) catXhr.abort();
    catXhr = $.ajax({
      type: 'POST',
      url: '<?= site_url("admin/accessories/employee_device_list_by_cat") ?>',
      data: { cat_id: catId },
      success: function (raw) {
        var data = JSON.parse(raw);
        if (!data.length) { list.innerHTML = emptyHTML('No devices in this category'); return; }
        list.innerHTML = data.map(function (el) { return deviceCard(el, false); }).join('');
        // Re-apply current search
        applySearch();
      },
      error: function (x) { if (x.statusText !== 'abort') toast('Failed to load stored devices', 'error'); }
    });
  }

  // ── Remove device ──
  window.removeDevice = function (productId, btn) {
    var card = btn.closest('.dnd-card');
    card.classList.add('being-saved');
    $.ajax({
      type: 'POST',
      url: '<?= site_url("admin/accessories/remove_device_using") ?>',
      data: { product_id: productId },
      success: function () {
        // Animate out then remove
        card.style.transition = 'opacity .2s, transform .2s';
        card.style.opacity = '0';
        card.style.transform = 'scale(.95)';
        setTimeout(function () {
          card.remove();
          var list = document.getElementById('device_using_List');
          if (!list.querySelector('.dnd-card')) list.innerHTML = emptyHTML('No devices assigned yet — drag one here');
          // Refresh stored list to return item
          loadStoredDevices(document.getElementById('cat_id').value);
          toast('Device removed', 'success');
        }, 200);
      },
      error: function () {
        card.classList.remove('being-saved');
        toast('Remove failed — please try again', 'error');
      }
    });
  };

  // ── Drag events (delegated on static #device_List panel) ──
  var deviceListPanel = document.getElementById('device_List_panel');

  deviceListPanel.addEventListener('dragstart', function (e) {
    var card = e.target.closest('.dnd-card:not(.emp-card)');
    if (!card) return;
    localStorage.setItem('dnd_id', card.dataset.id);
    card.classList.add('hold');
    // Hide after paint
    requestAnimationFrame(function () { card.classList.add('hide'); });
  });

  deviceListPanel.addEventListener('dragend', function (e) {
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

      if (panel.dataset.who === 'using_List') {
        // ── OPTIMISTIC: move card immediately ──
        var empId = document.getElementById('employee_id').value;
        if (!empId) {
          toast('Please select an employee first', 'error');
          return;
        }
        var deviceId = localStorage.getItem('dnd_id');
        // Convert to emp-card style
        card.classList.add('emp-card');
        card.removeAttribute('draggable');
        card.style.cursor = 'default';
        // Remove existing remove button if any
        var oldBtn = card.querySelector('.remove-btn');
        if (oldBtn) oldBtn.remove();
        var productId = card.dataset.id;
        var btn = document.createElement('button');
        btn.className = 'remove-btn';
        btn.textContent = '✕ Remove';
        btn.setAttribute('onclick', 'removeDevice(' + productId + ', this)');
        card.appendChild(btn);
        var empList = document.getElementById('device_using_List');
        var emptyEl = empList.querySelector('.empty-state');
        if (emptyEl) emptyEl.remove();
        empList.appendChild(card);

        // Save in background
        if (updateXhr) updateXhr.abort();
        card.classList.add('being-saved');
        updateXhr = $.ajax({
          type: 'POST',
          url: '<?= site_url("admin/accessories/update_device_using") ?>',
          data: { device_id: deviceId, employee_id: empId },
          success: function () {
            card.classList.remove('being-saved');
            localStorage.removeItem('dnd_id');
            toast('Device assigned ✓', 'success');
            // If stored list is now empty, show placeholder
            var sl = document.getElementById('device_List');
            if (!sl.querySelector('.dnd-card')) sl.innerHTML = emptyHTML('No devices in this category');
          },
          error: function (x) {
            if (x.statusText === 'abort') return;
            // Rollback: move card back
            card.classList.remove('being-saved', 'emp-card');
            card.setAttribute('draggable', 'true');
            card.style.cursor = '';
            var addedBtn = card.querySelector('.remove-btn');
            if (addedBtn) addedBtn.remove();
            document.getElementById('device_List').appendChild(card);
            toast('Failed to save — reverted', 'error');
          }
        });

      } else {
        // Dropped back to stored list — just reload it
        loadStoredDevices(document.getElementById('cat_id').value);
      }
    });
  });

  // ── Dropdown change handlers ──
  document.getElementById('employee_id').addEventListener('change', function () {
    loadEmployeeDevices(this.value);
  });
  document.getElementById('cat_id').addEventListener('change', function () {
    loadStoredDevices(this.value);
  });

  // ── Debounced search ──
  function applySearch() {
    var term = document.getElementById('search_device').value.toLowerCase().trim();
    document.querySelectorAll('#device_List .dnd-card').forEach(function (li) {
      li.style.display = li.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  }
  var searchDebounce;
  document.getElementById('search_device').addEventListener('input', function () {
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(applySearch, 180);
  });

  // ── Init Select2 ──
  $(document).ready(function () {
    $('#employee_id, #cat_id').select2({ width: '100%' });
    $('#employee_id').on('select2:select', function () {
      loadEmployeeDevices($(this).val());
    });
    $('#cat_id').on('select2:select', function () {
      loadStoredDevices($(this).val());
    });
  });

})();
</script>