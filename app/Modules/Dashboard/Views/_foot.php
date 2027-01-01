</main>

<script>
(function () {
  var sidebar = document.getElementById('sidebar');
  var mainWrap = document.querySelector('.main-wrap');
  var overlay = document.getElementById('overlay');
  var btn = document.getElementById('btnSidebar');
  var isMobile = function () { return window.matchMedia('(max-width: 767.98px)').matches; };

  btn.addEventListener('click', function () {
    if (isMobile()) {
      var open = sidebar.classList.toggle('is-open');
      overlay.classList.toggle('hidden', !open);
      btn.setAttribute('aria-expanded', String(open));
    } else {
      var collapsed = sidebar.classList.toggle('is-collapsed');
      if (mainWrap) mainWrap.classList.toggle('is-collapsed', collapsed);
      btn.setAttribute('aria-expanded', String(!collapsed));
    }
  });

  overlay.addEventListener('click', function () {
    sidebar.classList.remove('is-open');
    overlay.classList.add('hidden');
    btn.setAttribute('aria-expanded', 'false');
  });

  var dropdown = document.getElementById('searchDropdown');
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      sidebar.classList.remove('is-open');
      overlay.classList.add('hidden');
      if (dropdown) dropdown.classList.add('hidden');
      closeProfile();
      closeMore();
      closeCard();
    }
  });

  var profileBtn = document.getElementById('btnProfileMenu');
  var profileMenu = document.getElementById('profileDropdown');
  var closeProfile = function () {
    if (profileMenu) profileMenu.classList.add('hidden');
    if (profileBtn) profileBtn.setAttribute('aria-expanded', 'false');
  };
  if (profileBtn && profileMenu) {
    profileBtn.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = profileMenu.classList.toggle('hidden') === false;
      profileBtn.setAttribute('aria-expanded', String(open));
      if (dropdown) dropdown.classList.add('hidden');
    });
    document.addEventListener('click', function (e) {
      if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) closeProfile();
    });
  }

  var dateEl = document.getElementById('liveDate');
  var tick = function () {
    dateEl.textContent = new Date().toLocaleDateString('id-ID', {
      weekday: 'long', day: 'numeric', month: 'long', year: 'numeric'
    });
  };
  tick();
  setInterval(tick, 1000);

  var input = document.getElementById('searchInput');
  if (input && dropdown) {
    var resultsEl = document.getElementById('quickResults');
    var emptyEl = document.getElementById('quickEmpty');
    var allLink = document.getElementById('quickAll');
    var endpoint = input.getAttribute('data-endpoint') || '';
    var opacBase = input.getAttribute('data-opac') || '';
    var timer = null;
    var lastQuery = '';
    var activeReq = null;
    var minChars = 3;

    var opacUrl = function (q) {
      return opacBase + '?search=' + encodeURIComponent(q) + '&search_by=';
    };
    var hide = function () {
      dropdown.classList.add('hidden');
      input.setAttribute('aria-expanded', 'false');
    };
    var escapeHtml = function (value) {
      return String(value == null ? '' : value).replace(/[&<>"']/g, function (ch) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch];
      });
    };

    var render = function (items) {
      if (!items || !items.length) {
        resultsEl.innerHTML = '';
        emptyEl.classList.remove('hidden');
        return;
      }
      emptyEl.classList.add('hidden');
      resultsEl.innerHTML = items.map(function (book) {
        var cover = book.cover_url
          ? '<img src="' + escapeHtml(book.cover_url) + '" alt="" class="w-11 h-16 object-cover rounded-md bg-gray-100 shrink-0" loading="lazy">'
          : '<span class="w-11 h-16 rounded-md bg-orange-50 text-orange-300 flex items-center justify-center shrink-0"><i class="fa-solid fa-book-open"></i></span>';
        var badge = book.available > 0
          ? '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-600"><i class="fa-solid fa-circle text-[6px]"></i>Tersedia' + (book.available > 1 ? ' (' + book.available + ')' : '') + '</span>'
          : '<span class="inline-flex items-center gap-1 text-[11px] font-semibold text-red-500"><i class="fa-solid fa-circle text-[6px]"></i>Sedang Dipinjam</span>';
        var sub = book.author || book.publisher || '-';
        return '<a href="' + escapeHtml(book.detail_url) + '" role="option" class="flex items-center gap-3 px-3 py-2.5 hover:bg-orange-50 transition">'
          + cover
          + '<span class="min-w-0 flex-1">'
          + '<span class="block text-sm font-semibold text-gray-800 truncate">' + escapeHtml(book.title) + '</span>'
          + '<span class="block text-xs text-gray-500 truncate">' + escapeHtml(sub) + '</span>'
          + '<span class="mt-1 block">' + badge + '</span>'
          + '</span></a>';
      }).join('');
    };

    var doSearch = function (q) {
      lastQuery = q;
      emptyEl.classList.add('hidden');
      resultsEl.innerHTML = '<div class="px-4 py-6 text-center text-sm text-gray-400"><i class="fa-solid fa-spinner fa-spin mr-1"></i>Mencari koleksi...</div>';
      if (activeReq && activeReq.abort) {
        activeReq.abort();
      }
      activeReq = new AbortController();
      fetch(endpoint + '?q=' + encodeURIComponent(q), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: activeReq.signal
      }).then(function (res) {
        return res.json();
      }).then(function (data) {
        if (q !== lastQuery) return;
        render(data && data.results ? data.results : []);
      }).catch(function (err) {
        if (err && err.name === 'AbortError') return;
        render([]);
      });
    };

    input.addEventListener('input', function () {
      var q = input.value.trim();
      if (allLink) allLink.setAttribute('href', opacUrl(q));
      clearTimeout(timer);
      if (q.length < minChars) {
        resultsEl.innerHTML = '';
        emptyEl.classList.add('hidden');
        if (q.length === 0) hide();
        return;
      }
      dropdown.classList.remove('hidden');
      input.setAttribute('aria-expanded', 'true');
      timer = setTimeout(function () { doSearch(q); }, 250);
    });

    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        var q = input.value.trim();
        if (q !== '') window.location.href = opacUrl(q);
      }
    });

    document.addEventListener('click', function (e) {
      if (!input.contains(e.target) && !dropdown.contains(e.target)) hide();
    });
  }

  document.querySelectorAll('[data-tab-group]').forEach(function (group) {
    group.querySelectorAll('.tab-btn').forEach(function (btnTab) {
      btnTab.addEventListener('click', function () {
        var name = btnTab.getAttribute('data-tab');
        group.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.toggle('is-active', b === btnTab); });
        group.querySelectorAll('[data-tab-panel]').forEach(function (panel) {
          var show = panel.getAttribute('data-tab-panel') === name;
          panel.classList.toggle('hidden', !show);
        });
      });
    });
  });

  // ===== Bottom Navbar (mobile) =====
  var bottomNav = document.getElementById('bottomNav');
  if (bottomNav) {
    var paths = {
      'dashboard': ['dashboard'],
      'opac': ['opac'],
      'member/riwayat': ['member/riwayat', 'riwayat']
    };
    var nowPath = window.location.pathname.replace(/\/+$/, '');
    var activeNav = '';
    Object.keys(paths).forEach(function (key) {
      paths[key].forEach(function (seg) {
        if (nowPath.indexOf('/' + seg) !== -1 || nowPath === '/' + seg) activeNav = key;
      });
    });
    if (activeNav !== '') {
      bottomNav.querySelectorAll('[data-nav]').forEach(function (el) {
        if (el.getAttribute('data-nav') === activeNav) {
          el.classList.remove('text-gray-500');
          el.classList.add('text-orange-600', 'is-active');
        }
      });
    }
  }

  // ===== Drawer "Lainnya" =====
  var moreDrawer = document.getElementById('moreDrawer');
  var btnOpenMore = document.getElementById('btnOpenMore');
  var closeMore = function () {
    if (moreDrawer) moreDrawer.classList.add('hidden');
    if (btnOpenMore) btnOpenMore.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('overflow-hidden');
  };
  if (moreDrawer && btnOpenMore) {
    btnOpenMore.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = moreDrawer.classList.toggle('hidden') === false;
      btnOpenMore.setAttribute('aria-expanded', String(open));
      if (open) { closeCard(); document.body.classList.add('overflow-hidden'); }
      else { document.body.classList.remove('overflow-hidden'); }
    });
    moreDrawer.querySelectorAll('[data-close-more]').forEach(function (el) {
      el.addEventListener('click', closeMore);
    });
  }

  // ===== Bottom-Sheet "Kartu Saya" =====
  var cardSheet = document.getElementById('cardSheet');
  var cardPanel = cardSheet ? cardSheet.querySelector('[data-card-panel]') : null;
  var wakeLock = null;
  var requestWakeLock = function () {
    if (!navigator.wakeLock || document.hidden) return;
    try {
      var p = navigator.wakeLock.request('screen');
      if (p && p.then) p.then(function (l) { wakeLock = l; }).catch(function () {});
    } catch (e) {}
  };
  if (navigator.wakeLock) {
    document.addEventListener('visibilitychange', function () {
      if (document.visibilityState === 'visible' && cardSheet && !cardSheet.classList.contains('hidden')) {
        requestWakeLock();
      }
    });
  }
  var releaseWakeLock = function () {
    if (wakeLock && wakeLock.release) { wakeLock.release().catch(function () {}); }
    wakeLock = null;
  };
  var closeCard = function () {
    if (cardSheet) cardSheet.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    releaseWakeLock();
  };
  if (cardSheet) {
    var openCard = function (e) {
      if (e) e.stopPropagation();
      closeMore();
      cardSheet.classList.remove('hidden');
      document.body.classList.add('overflow-hidden');
      requestWakeLock();
    };
    cardSheet.querySelectorAll('[data-open-card]').forEach(function (el) {
      el.addEventListener('click', openCard);
    });
    document.querySelectorAll('[data-open-card]').forEach(function (el) {
      if (cardSheet.contains(el)) return;
      el.addEventListener('click', openCard);
    });
    cardSheet.querySelectorAll('[data-close-card]').forEach(function (el) {
      el.addEventListener('click', closeCard);
    });

    var touch = { y: 0, start: null, el: null };
    if (cardPanel) {
      cardPanel.addEventListener('touchstart', function (e) {
        touch.y = e.touches[0].clientY;
        touch.start = e.touches[0].clientY;
        touch.el = e.target;
      }, { passive: true });
      cardPanel.addEventListener('touchmove', function (e) {
        var dy = e.touches[0].clientY - touch.y;
        if (dy > 0 && !cardSheet.classList.contains('hidden')) {
          cardPanel.style.transform = 'translateY(' + Math.min(dy, 220) + 'px)';
          cardPanel.style.opacity = String(Math.max(0.7, 1 - dy / 320));
        }
      }, { passive: true });
      cardPanel.addEventListener('touchend', function (e) {
        var dy = e.changedTouches[0].clientY - touch.start;
        cardPanel.style.transform = '';
        cardPanel.style.opacity = '';
        if (dy > 110) closeCard();
      }, { passive: true });
    }
  }
})();
</script>

</body>
</html>
