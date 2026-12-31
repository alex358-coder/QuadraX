(function () {
  const drawer    = document.getElementById('complaintDrawer');
  const backdrop  = document.getElementById('drawerBackdrop');
  const closeBtn  = document.getElementById('drawerClose');
  const titleEl   = document.getElementById('drawerTitle');
  const subEl     = document.getElementById('drawerSub');
  const bodyEl    = document.getElementById('drawerBody');
  const footEl    = document.getElementById('drawerFoot');
  if (!drawer) return;

  const ROLE = (window.__LOKSETU_ROLE__ || 'department');
  const IS_HEAD = ROLE === 'head' || ROLE === 'admin';

  function statusMeta(s) {
    return ({
      registered:   { cls: 'pill--blue',   text: 'Registered' },
      under_review: { cls: 'pill--blue',   text: 'Under review' },
      assigned:     { cls: 'pill--blue',   text: 'Assigned' },
      resolved:     { cls: 'pill--green',  text: 'Resolved' },
      resolved_pending_confirmation: { cls: 'pill--orange', text: 'Awaiting confirm' },
      strict_action_issued: { cls: 'pill--red', text: 'Strict action' },
      escalated:    { cls: 'pill--red',    text: 'Escalated' },
      closed:       { cls: 'pill--grey',   text: 'Closed' },
    })[s] || { cls: 'pill--grey', text: s };
  }

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, ch => ({
      '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'
    }[ch]));
  }

  function fmt(s) {
    if (!s) return '';
    const d = new Date(s.replace(' ', 'T') + (s.includes('Z') ? '' : 'Z'));
    if (isNaN(d)) return s;
    return d.toLocaleString('en-IN', {
      day: '2-digit', month: 'short', year: 'numeric',
      hour: '2-digit', minute: '2-digit'
    });
  }

  function open(id) {
    drawer.classList.add('is-open');
    bodyEl.innerHTML = '<div class="empty-state"><div class="empty-state__title">Loading…</div></div>';
    footEl.innerHTML = '';
    titleEl.textContent = 'Complaint';
    subEl.textContent = '';
    load(id);
  }

  function close() {
    drawer.classList.remove('is-open');
  }

  async function load(id) {
    try {
      const res = await api.get('api/complaint_detail.php?id=' + id);
      if (!res || !res.success) throw new Error('Bad response');
      render(res.data);
    } catch (e) {
      bodyEl.innerHTML =
        '<div class="empty-state"><div class="empty-state__title">Could not load</div>' +
        '<div class="empty-state__hint">' + esc(e.message || 'Try again') + '</div></div>';
    }
  }

  function render(c) {
    const m = statusMeta(c.status);
    titleEl.textContent = c.title || ('Complaint ' + c.id);
    subEl.innerHTML = '<span class="pill ' + m.cls + '">' + m.text + '</span>' +
      ' &nbsp;·&nbsp; ' + esc(c.complaint_number || ('#' + c.id));

    const tabs = `
      <div class="filter-chips" style="margin-bottom:14px" id="detailTabs">
        <button class="filter-chip is-active" data-tab="overview">Overview</button>
        <button class="filter-chip" data-tab="history">History</button>
        <button class="filter-chip" data-tab="attachments">Attachments (${c.attachments.length})</button>
      </div>
      <div id="detailTabBody"></div>
    `;
    bodyEl.innerHTML = tabs;

    const tabBody = document.getElementById('detailTabBody');

    function showTab(name) {
      if (name === 'overview') {
        tabBody.innerHTML = `
          <div class="card card--pad" style="margin-bottom:12px">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px">Description</div>
            <div style="font-size:13.5px;line-height:1.6">${esc(c.description_original || '')}</div>
            ${c.description_en && c.description_en !== c.description_original ? `
              <div style="margin-top:14px;padding-top:12px;border-top:1px dashed var(--border)">
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px">English</div>
                <div style="font-size:13px;color:var(--text-muted);line-height:1.5">${esc(c.description_en)}</div>
              </div>` : ''}
          </div>

          <div class="card card--pad" style="margin-bottom:12px">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Category</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc((c.category && c.category.name_en) || 'Uncategorised')}</div>
              </div>
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Priority</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc((c.priority || 'medium').toUpperCase())}</div>
              </div>
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Department</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc(c.department || '—')}</div>
              </div>
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Officer</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc(c.officer ? c.officer.name : 'Unassigned')}</div>
              </div>
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Location</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc(c.location_text || '—')}</div>
              </div>
              <div>
                <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em">Citizen</div>
                <div style="font-weight:600;color:var(--navy-800);margin-top:2px">${esc((c.citizen && c.citizen.name) || '—')}</div>
              </div>
            </div>
          </div>

          <div class="card card--pad">
            <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px">Created</div>
            <div style="font-size:13px">${fmt(c.created_at)}</div>
            ${c.resolved_at ? `
              <div style="font-size:11px;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-top:12px;margin-bottom:6px">Resolved</div>
              <div style="font-size:13px">${fmt(c.resolved_at)}</div>` : ''}
          </div>
        `;
      } else if (name === 'history') {
        if (!c.history.length) {
          tabBody.innerHTML = '<div class="empty-state"><div class="empty-state__title">No history yet</div></div>';
        } else {
          tabBody.innerHTML = '<div class="card card--pad" style="padding:0">' +
            c.history.map(h => {
              const hm = statusMeta(h.status);
              return `
                <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:grid;grid-template-columns:1fr auto;gap:12px;align-items:start">
                  <div>
                    <div style="font-weight:600;color:var(--navy-800);font-size:13.5px">${esc(hm.text)}</div>
                    <div style="font-size:12px;color:var(--text-muted);margin-top:3px">${esc(h.remark || '')}</div>
                    ${h.officer_name ? '<div style="font-size:11px;color:var(--text-muted);margin-top:3px">by ' + esc(h.officer_name) + '</div>' : ''}
                  </div>
                  <div style="font-size:11px;color:var(--text-muted);white-space:nowrap">${fmt(h.created_at)}</div>
                </div>
              `;
            }).join('') +
            '</div>';
        }
      } else if (name === 'attachments') {
        if (!c.attachments.length) {
          tabBody.innerHTML = '<div class="empty-state"><div class="empty-state__title">No attachments</div></div>';
        } else {
          tabBody.innerHTML = '<div class="card card--pad">' +
            '<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:10px">' +
            c.attachments.map(a =>
              '<a href="' + esc(a.file_path) + '" target="_blank" rel="noopener" style="display:block;border:1px solid var(--border);border-radius:10px;overflow:hidden">' +
              (a.file_type === 'image'
                ? '<img src="' + esc(a.file_path) + '" style="width:100%;height:120px;object-fit:cover;display:block" alt="">'
                : '<div style="height:120px;display:grid;place-items:center;background:var(--grey-100);color:var(--text-muted);font-size:12px">Video</div>') +
              '</button>' +
              '<div style="padding:8px;font-size:11px;color:var(--text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">' +
              esc(a.original_name || ('Attachment ' + a.id)) + '</div>' +
              '</a>'
            ).join('') +
            '</div></div>';
        }
      }
    }

    document.getElementById('detailTabs').addEventListener('click', e => {
      const btn = e.target.closest('.filter-chip');
      if (!btn) return;
      document.querySelectorAll('#detailTabs .filter-chip').forEach(b => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      showTab(btn.dataset.tab);
    });

    showTab('overview');
    renderActions(c);
  }

  function renderActions(c) {
    const buttons = [];
    const s = c.status;

    if (!IS_HEAD) {
      if (s === 'registered') {
        buttons.push(['under_review', 'Start review', 'btn--primary']);
      }
      if (s === 'registered' || s === 'under_review') {
        buttons.push(['assigned', 'Take up', 'btn--primary']);
      }
      if (s === 'assigned' || s === 'under_review' || s === 'registered') {
        buttons.push(['resolved', 'Mark resolved', 'btn--primary']);
      }
    } else {
      if (s === 'escalated') {
        buttons.push(['strict_action', 'Strict action', 'btn--warn']);
        buttons.push(['final_close', 'Final close', 'btn--primary']);
        buttons.push(['reject', 'Reject', 'btn--danger']);
      }
      if (s === 'strict_action_issued') {
        buttons.push(['final_close', 'Final close', 'btn--primary']);
        buttons.push(['reject', 'Reject', 'btn--danger']);
      }
      if (s === 'resolved' || s === 'resolved_pending_confirmation') {
        buttons.push(['final_close', 'Close', 'btn--primary']);
      }
    }

    if (!buttons.length) {
      footEl.innerHTML = '<span style="font-size:12px;color:var(--text-muted)">No actions available for this status.</span>';
      return;
    }

    footEl.innerHTML =
      '<textarea class="textarea" id="actionRemark" placeholder="Remark (optional)" style="flex:1 1 100%;min-height:70px;margin-bottom:8px"></textarea>' +
      buttons.map(b =>
        '<button class="btn ' + b[2] + '" data-action="' + b[0] + '">' + b[1] + '</button>'
      ).join('');

    footEl.addEventListener('click', async e => {
      const btn = e.target.closest('button[data-action]');
      if (!btn) return;
      const action = btn.dataset.action;
      const remark = (document.getElementById('actionRemark').value || '').trim();
      const needsConfirm = ['reject', 'final_close', 'strict_action', 'resolved'].includes(action);
      if (needsConfirm && !confirm('Confirm "' + btn.textContent + '"?')) return;

      btn.disabled = true;
      try {
        const res = await api.post('api/complaint_action.php', {
          complaint_id: c.id,
          action: action,
          remark: remark
        });
        if (res && res.success) {
          api.toast('Action applied', 'success');
          close();
          if (typeof window.reloadDashboard === 'function') {
            window.reloadDashboard();
          } else {
            location.reload();
          }
        }
      } catch (err) {
        api.toast(err.message || 'Action failed', 'error');
        btn.disabled = false;
      }
    });
  }

  document.querySelectorAll('.complaint-row').forEach(row => {
    row.addEventListener('click', () => {
      const id = row.dataset.id;
      if (id) open(id);
    });
  });

  document.addEventListener('click', e => {
    if (e.target.closest('.complaint-row')) {
      const id = e.target.closest('.complaint-row').dataset.id;
      if (id) open(id);
    }
  });

  closeBtn.addEventListener('click', close);
  backdrop.addEventListener('click', close);
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') close();
  });

  window.openComplaintDrawer = open;
})();