/*
 * Global Search untuk navbar.
 * - Hanya membaca data melalui GET /global-search (sudah dilindungi auth dan throttle di server).
 * - Semua teks hasil dimasukkan dengan textContent, bukan innerHTML.
 * - Ctrl+K (atau Cmd+K) memfokuskan kolom pencarian.
 */

const MIN_CHARS = 2;
const MAX_WORDS = 4;
const DEBOUNCE_MS = 300;
const MOBILE_QUERY = window.matchMedia('(max-width: 767.98px)');

const wrap = document.getElementById('globalSearchWrap');

if (wrap) {
  const input = document.getElementById('globalSearchInput');
  const toggle = document.getElementById('globalSearchToggle');
  const panel = document.getElementById('globalSearchPanel');
  const endpoint = wrap.dataset.url;

  let debounceTimer = null;
  let controller = null;
  let links = [];
  let activeIndex = -1;

  const clearNode = (node) => {
    while (node.firstChild) {
      node.removeChild(node.firstChild);
    }
  };

  const setPanelOpen = (open) => {
    panel.hidden = !open;
    if (!open) {
      activeIndex = -1;
      setActive(-1);
    }
  };

  const renderMessage = (text) => {
    clearNode(panel);
    const message = document.createElement('div');
    message.className = 'gs-message';
    message.textContent = text;
    panel.appendChild(message);
    links = [];
  };

  const setActive = (index) => {
    links.forEach((link, i) => link.classList.toggle('gs-active', i === index));
    if (index >= 0 && links[index]) {
      links[index].scrollIntoView({ block: 'nearest' });
    }
  };

  const buildItem = (item) => {
    const link = document.createElement('a');
    link.className = 'gs-item';
    link.href = item.url;

    const title = document.createElement('div');
    title.className = 'gs-item-title';
    title.textContent = item.title;
    link.appendChild(title);

    if (item.subtitle) {
      const subtitle = document.createElement('div');
      subtitle.className = 'gs-item-subtitle';
      subtitle.textContent = item.subtitle;
      link.appendChild(subtitle);
    }

    return link;
  };

  const renderResults = (categories, query) => {
    clearNode(panel);
    links = [];
    activeIndex = -1;

    const total = categories.reduce((sum, cat) => sum + cat.items.length, 0);

    if (total === 0) {
  setPanelOpen(false);
  return;
}

    categories.forEach((cat) => {
      if (cat.items.length === 0) {
        return;
      }

      const section = document.createElement('div');
      section.className = 'gs-section';

      const heading = document.createElement('div');
      heading.className = 'gs-section-title';
      heading.textContent = cat.label;
      section.appendChild(heading);

      cat.items.forEach((item) => {
        const link = buildItem(item);
        links.push(link);
        section.appendChild(link);
      });

      if (cat.more && cat.more_url) {
        const more = document.createElement('a');
        more.className = 'gs-more';
        more.href = cat.more_url;
        more.textContent = 'Lihat semua hasil';
        links.push(more);
        section.appendChild(more);
      }

      panel.appendChild(section);
    });
  };

  const runSearch = async (query) => {
    if (controller) {
      controller.abort();
    }
    controller = new AbortController();

    renderMessage('Mencari...');

    try {
      const page = wrap.dataset.page || 'all';

      const response = await fetch(
        `${endpoint}?q=${encodeURIComponent(query)}&scope=${encodeURIComponent(page)}`,
        {
        method: 'GET',
        headers: {
          Accept: 'application/json',
          'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
        signal: controller.signal,
      });

      if (response.status === 401 || response.redirected) {
        renderMessage('Sesi berakhir. Silakan muat ulang halaman dan login kembali.');
        return;
      }

      if (response.status === 429) {
        renderMessage('Terlalu banyak permintaan. Tunggu sebentar lalu coba lagi.');
        return;
      }

      const data = await response.json().catch(() => null);

      if (!response.ok || !data || !Array.isArray(data.categories)) {
        renderMessage((data && data.message) || 'Pencarian gagal. Silakan coba lagi.');
        return;
      }

      renderResults(data.categories, query);
    } catch (error) {
      if (error.name === 'AbortError') {
        return;
      }
      renderMessage('Pencarian gagal. Silakan coba lagi.');
    }
  };

  const handleInput = () => {
  const query = input.value.trim().replace(/\s+/g, ' ');

  clearTimeout(debounceTimer);

  if (query === '') {
    if (controller) {
      controller.abort();
    }
    setPanelOpen(false);
    return;
  }

  // Sembunyikan popup jika kurang dari 2 karakter
  if (query.length < MIN_CHARS) {
    if (controller) {
      controller.abort();
    }
    setPanelOpen(false);
    return;
  }

  setPanelOpen(true);

  if (query.split(' ').length > MAX_WORDS) {
    renderMessage(`Pencarian maksimal ${MAX_WORDS} kata.`);
    return;
  }

  debounceTimer = setTimeout(() => runSearch(query), DEBOUNCE_MS);
};

  const closeMobile = () => {
    wrap.classList.remove('gs-mobile-open');
  };

  const openMobile = () => {
    wrap.classList.add('gs-mobile-open');
    input.focus();
  };

  input.addEventListener('input', handleInput);

  input.addEventListener('focus', () => {
  if (input.value.trim().length >= MIN_CHARS) {
    setPanelOpen(true);
  } else {
    setPanelOpen(false);
  }
});

  input.addEventListener('keydown', (event) => {
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      if (links.length === 0) {
        return;
      }
      event.preventDefault();
      const delta = event.key === 'ArrowDown' ? 1 : -1;
      activeIndex = (activeIndex + delta + links.length) % links.length;
      setActive(activeIndex);
    } else if (event.key === 'Enter') {
      if (activeIndex >= 0 && links[activeIndex]) {
        event.preventDefault();
        window.location.href = links[activeIndex].href;
      }
    } else if (event.key === 'Escape') {
      setPanelOpen(false);
      closeMobile();
      input.blur();
    }
  });

  if (toggle) {
    toggle.addEventListener('click', () => {
      if (wrap.classList.contains('gs-mobile-open')) {
        closeMobile();
        setPanelOpen(false);
      } else {
        openMobile();
      }
    });
  }

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      if (MOBILE_QUERY.matches) {
        openMobile();
      } else {
        input.focus();
        input.select();
      }
    }
  });

  document.addEventListener('click', (event) => {
    if (!wrap.contains(event.target)) {
      setPanelOpen(false);
      closeMobile();
    }
  });
}
