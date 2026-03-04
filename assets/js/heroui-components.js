/**
 * HeroUI Components v1.2.1 - Optimized JS
 * @package AIContentGeneratorPro
 */
(function() {
  'use strict';

  const H = {
    version: '1.2.1',
    
    // Icons
    I: {
      Eye: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>',
      Edit: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>',
      Plus: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>',
      Check: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20,6 9,17 4,12"/></svg>',
      X: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>',
      Warning: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/></svg>',
      Info: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/></svg>',
      Star: '<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="12,2 15.09,8.26 22,9.27 17,14.14 18.18,21.02 12,17.77 5.82,21.02 7,14.14 2,9.27 8.91,8.26"/></svg>',
      Settings: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
      Dashboard: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>',
      Cloud: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 10h-1.26A8 8 0 1 0 9 20h9a5 5 0 0 0 0-10z"/></svg>',
      Sparkles: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3l1.912 5.813L20 10.5l-6.088 1.687L12 18l-1.912-5.813L4 10.5l6.088-1.687L12 3z"/></svg>',
      Image: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21,15 16,10 5,21"/></svg>',
      Code: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="16,18 22,12 16,6"/><polyline points="8,6 2,12 8,18"/></svg>',
      ExternalLink: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15,3 21,3 21,9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>',
      Refresh: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 4 23 10 17 10"/><path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"/></svg>'
    },

    // Toast
    Toast: {
      container: null,
      
      init() {
        if (!this.container) {
          this.container = document.createElement('div');
          this.container.className = 'heroui-toast-container';
          document.body.appendChild(this.container);
        }
      },
      
      show(msg, type = 'default', duration = 3000) {
        this.init();
        const t = document.createElement('div');
        t.className = `heroui-toast heroui-toast-${type}`;
        const icon = type === 'success' ? H.I.Check : type === 'danger' ? H.I.X : H.I.Info;
        t.innerHTML = `<span>${icon}</span><span class="heroui-toast-message">${msg}</span><button class="heroui-toast-close">${H.I.X}</button>`;
        this.container.appendChild(t);
        t.querySelector('.heroui-toast-close').onclick = () => t.remove();
        setTimeout(() => t.remove(), duration);
      },
      
      success: (m) => H.Toast.show(m, 'success'),
      error: (m) => H.Toast.show(m, 'danger'),
      warning: (m) => H.Toast.show(m, 'warning'),
      info: (m) => H.Toast.show(m, 'primary')
    },

    // Modal
    Modal: {
      open(id) {
        const m = document.getElementById(id);
        if (m) { m.classList.add('heroui-modal-open'); document.body.style.overflow = 'hidden'; }
      },
      close(id) {
        const m = document.getElementById(id);
        if (m) { m.classList.remove('heroui-modal-open'); document.body.style.overflow = ''; }
      }
    },

    // Drawer
    Drawer: {
      open(id) {
        const d = document.getElementById(id);
        if (d) { d.classList.add('heroui-drawer-open'); document.body.style.overflow = 'hidden'; }
      },
      close(id) {
        const d = document.getElementById(id);
        if (d) { d.classList.remove('heroui-drawer-open'); document.body.style.overflow = ''; }
      }
    },

    // Tabs
    Tabs: {
      init() {
        document.querySelectorAll('.heroui-tabs').forEach(tc => {
          const tabs = tc.querySelectorAll('.heroui-tab');
          const panels = tc.querySelectorAll('.heroui-tab-panel');
          tabs.forEach(tab => {
            tab.onclick = () => {
              tabs.forEach(t => t.classList.remove('heroui-tab-active'));
              tab.classList.add('heroui-tab-active');
              panels.forEach(p => p.classList.toggle('heroui-hidden', p.dataset.panel !== tab.dataset.tab));
            };
          });
        });
      }
    },

    // Select
    Select: {
      init() {
        document.querySelectorAll('.heroui-select-wrapper').forEach(w => {
          const btn = w.querySelector('.heroui-select-button');
          const dd = w.querySelector('.heroui-select-dropdown');
          if (!btn || !dd) return;
          
          btn.onclick = (e) => {
            e.stopPropagation();
            document.querySelectorAll('.heroui-select-open').forEach(s => s.classList.remove('heroui-select-open'));
            w.classList.toggle('heroui-select-open');
          };
          
          dd.querySelectorAll('.heroui-select-option').forEach(o => {
            o.onclick = () => {
              btn.querySelector('.heroui-select-value').textContent = o.textContent.trim();
              dd.querySelectorAll('.heroui-select-option').forEach(x => x.classList.remove('heroui-select-option-selected'));
              o.classList.add('heroui-select-option-selected');
              w.classList.remove('heroui-select-open');
              w.dispatchEvent(new CustomEvent('change', { detail: { value: o.dataset.value } }));
            };
          });
        });
        
        document.onclick = () => document.querySelectorAll('.heroui-select-open').forEach(s => s.classList.remove('heroui-select-open'));
      }
    },

    // Copy
    async copy(text) {
      try {
        await navigator.clipboard.writeText(text);
        H.Toast.success('Copiado al portapapeles');
        return true;
      } catch (e) {
        H.Toast.error('Error al copiar');
        return false;
      }
    },

    // Skeleton Table
    skeletonTable(rows = 5, cols = 4) {
      let html = '<div class="heroui-table-wrapper"><table class="heroui-table"><thead><tr>';
      for (let c = 0; c < cols; c++) html += '<th style="padding:14px 18px"><div class="heroui-skeleton" style="height:12px;width:80%"></div></th>';
      html += '</tr></thead><tbody>';
      for (let r = 0; r < rows; r++) {
        html += '<tr>';
        for (let c = 0; c < cols; c++) html += `<td style="padding:14px 18px"><div class="heroui-skeleton" style="height:14px;width:${60 + Math.random() * 40}%"></div></td>`;
        html += '</tr>';
      }
      return html + '</tbody></table></div>';
    },

    // Init
    init() {
      this.Tabs.init();
      this.Select.init();
      document.querySelectorAll('.heroui-modal-overlay').forEach(o => {
        o.onclick = (e) => { if (e.target === o) H.Modal.close(o.closest('.heroui-modal-wrapper').id); };
      });
      document.querySelectorAll('.heroui-drawer-overlay').forEach(o => {
        o.onclick = (e) => { if (e.target === o) H.Drawer.close(o.closest('.heroui-drawer-wrapper').id); };
      });
      console.log('HeroUI v' + this.version + ' ready');
    }
  };

  // Icons alias
  H.Icons = H.I;
  
  // Expose
  window.HeroUI = H;
  
  // Init on ready
  document.addEventListener('DOMContentLoaded', () => H.init());

})();
