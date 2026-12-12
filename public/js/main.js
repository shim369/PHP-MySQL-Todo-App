'use strict';

(() => {
  const app = document.getElementById('app');
  if (!app || !document.getElementById('mainForm')) return;
  const token = app.dataset.token;
  const list = document.getElementById('taskList');
  const form = document.getElementById('mainForm');
  const titleInput = document.getElementById('newTaskInput');
  const urlInput = document.getElementById('newTaskUrl');
  const search = document.getElementById('searchInput');
  let shapeFilter = 'all';
  let viewMode = 'all';
  let editingId = null;
  const shapes = ['circle', 'square', 'line'];

  const request = (action, data = {}) => fetch(`?action=${action}`, {
    method: 'POST',
    body: new URLSearchParams({ ...data, token })
  }).then(response => {
    if (!response.ok) throw new Error('The task could not be updated.');
    return response.headers.get('content-type')?.includes('json') ? response.json() : null;
  });

  const cards = () => [...list.querySelectorAll('.task-card')];
  const taskData = card => ({
    id: card.dataset.id,
    title: card.dataset.title,
    url: card.dataset.url,
    completed: card.dataset.completed === '1'
  });
  const safeTaskUrl = value => {
    try {
      const url = new URL(value);
      return ['http:', 'https:'].includes(url.protocol) ? url.href : '';
    } catch {
      return '';
    }
  };
  const createTaskTitle = (title, url) => {
    const titleElement = document.createElement('span');
    titleElement.className = 'task-title';
    const safeUrl = safeTaskUrl(url);
    if (safeUrl) {
      const link = document.createElement('a');
      link.className = 'task-link';
      link.href = safeUrl;
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.textContent = title;
      titleElement.appendChild(link);
    } else {
      titleElement.textContent = title;
    }
    return titleElement;
  };

  function render() {
    const query = search.value.trim().toLowerCase();
    const all = cards();
    let visible = all.filter(card => {
      const task = taskData(card);
      if (viewMode === 'active' && task.completed) return false;
      if (shapeFilter !== 'all' && card.dataset.shape !== shapeFilter) return false;
      if (query && !task.title.toLowerCase().includes(query)) return false;
      return true;
    });
    all.forEach(card => { card.hidden = !visible.includes(card); });
    if (!visible.length && !document.querySelector('.empty-state')) {
      const empty = document.createElement('div');
      empty.className = 'empty-state';
      list.appendChild(empty);
    } else if (visible.length) {
      list.querySelector('.empty-state')?.remove();
    }
    const empty = list.querySelector('.empty-state');
    if (empty) {
      empty.textContent = viewMode === 'active' ? 'No in-progress tasks match the current filters.' : 'No tasks match the current filters.';
    }

    const done = all.filter(card => taskData(card).completed).length;
    const total = all.length;
    document.getElementById('statTotal').textContent = total;
    document.getElementById('statActive').textContent = total - done;
    document.getElementById('statDone').textContent = done;
    document.getElementById('taskCounter').textContent = `${done} / ${total} Completed`;
    document.getElementById('completionRateText').textContent = `${total ? Math.round(done / total * 100) : 0}% Done`;
    document.getElementById('viewHeading').textContent = viewMode === 'active' ? 'IN PROGRESS' : 'ALL TASKS';
    document.getElementById('mcmCircle1').style.transform = `scale(${0.88 + Math.min(total, 5) * 0.04})`;
    document.getElementById('mcmCircle2').style.transform = `scale(${0.88 + (total ? done / total : 0) * 0.22})`;
    document.getElementById('mcmRect1').style.transform = `scale(${0.88 + Math.min(all.filter(c => c.dataset.shape === 'square').length, 5) * 0.04})`;
    document.getElementById('mcmRect2').style.transform = `scale(${0.88 + Math.min(all.filter(c => c.dataset.shape === 'line').length, 5) * 0.04})`;
  }

  function addCard(id, title, url) {
    const card = document.createElement('div');
    card.className = 'task-card';
    card.dataset.id = id;
    card.dataset.title = title;
    card.dataset.url = url;
    card.dataset.completed = '0';
    card.dataset.shape = 'circle';
    card.innerHTML = '<div class="task-left"><div class="bauhaus-marker" title="Change form"><div class="shape-circle"></div></div><div class="task-content"><div class="task-title-row"><span class="task-title"></span></div><div class="task-meta"><span class="yellow-accent-bar"></span><span class="task-tag">Task</span><span class="task-date-badge">Today</span></div></div></div><div class="task-actions"><button type="button" class="icon-action edit" title="Edit task">✎</button><button type="button" class="icon-action delete" title="Delete task">×</button><button type="button" class="checkbox-box" aria-label="Toggle completed"></button></div>';
    card.querySelector('.task-title').replaceWith(createTaskTitle(title, url));
    list.prepend(card);
    bindCard(card);
  }

  function bindCard(card) {
    card.dataset.shape ||= shapes[Number(card.dataset.id) % shapes.length] || 'circle';
    const marker = card.querySelector('.bauhaus-marker');
    marker.querySelector('[class^="shape-"]').className = `shape-${card.dataset.shape}`;
    marker.addEventListener('click', () => {
      const next = shapes[(shapes.indexOf(card.dataset.shape) + 1) % shapes.length];
      card.dataset.shape = next;
      marker.querySelector('[class^="shape-"]').className = `shape-${next}`;
      card.querySelector('.task-tag').textContent = next === 'circle' ? 'Urgent' : next === 'square' ? 'Studio' : 'Flow';
      render();
    });
    card.querySelector('.checkbox-box').addEventListener('click', () => {
      request('toggle', { id: card.dataset.id }).then(json => {
        card.dataset.completed = json.is_done ? '1' : '0';
        card.classList.toggle('completed', json.is_done);
        const checkbox = card.querySelector('.checkbox-box');
        checkbox.classList.toggle('checked', json.is_done);
        checkbox.textContent = json.is_done ? '✓' : '';
        render();
      }).catch(error => alert(error.message));
    });
    card.querySelector('.delete').addEventListener('click', () => {
      if (!confirm('Delete this task?')) return;
      request('delete', { id: card.dataset.id }).then(() => { card.remove(); render(); }).catch(error => alert(error.message));
    });
    card.querySelector('.edit').addEventListener('click', () => {
      if (editingId === card.dataset.id) return;
      editingId = card.dataset.id;
      const input = document.createElement('input');
      input.className = 'inline-edit-input';
      input.value = card.dataset.title;
      const title = card.querySelector('.task-title');
      title.replaceWith(input);
      input.focus();
      let saving = false;
      const save = () => {
        const value = input.value.trim();
        if (!value || !input.isConnected || saving) return;
        saving = true;
        request('update', { id: card.dataset.id, title: value, urls: card.dataset.url }).then(() => {
          card.dataset.title = value;
          input.replaceWith(createTaskTitle(value, card.dataset.url));
          editingId = null;
        }).catch(error => {
          saving = false;
          alert(error.message);
          input.focus();
        });
      };
      const cancel = () => {
        if (!input.isConnected || saving) return;
        input.removeEventListener('blur', save);
        input.replaceWith(createTaskTitle(card.dataset.title, card.dataset.url));
        editingId = null;
      };
      input.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
          event.preventDefault();
          save();
        }
        if (event.key === 'Escape') {
          event.preventDefault();
          cancel();
        }
      });
      input.addEventListener('blur', save);
    });
  }

  cards().forEach(bindCard);
  form.addEventListener('submit', event => {
    event.preventDefault();
    const title = titleInput.value.trim();
    if (!title) return;
    request('add', { title, urls: urlInput.value.trim() }).then(json => {
      addCard(json.id, title, urlInput.value.trim());
      titleInput.value = '';
      urlInput.value = '';
      render();
    }).catch(error => alert(error.message));
  });
  document.querySelectorAll('.pill[data-shape-filter]').forEach(pill => pill.addEventListener('click', () => {
    document.querySelectorAll('.pill[data-shape-filter]').forEach(item => item.classList.remove('active'));
    pill.classList.add('active');
    shapeFilter = pill.dataset.shapeFilter;
    render();
  }));
  const setView = mode => {
    viewMode = mode;
    search.value = '';
    shapeFilter = 'all';
    document.querySelectorAll('.nav-btn[data-view]').forEach(button => {
      const selected = button.dataset.view === mode;
      button.classList.toggle('active', selected);
      button.setAttribute('aria-pressed', String(selected));
    });
    document.querySelectorAll('.pill[data-shape-filter]').forEach(item => item.classList.toggle('active', item.dataset.shapeFilter === 'all'));
    render();
  };
  document.querySelectorAll('.nav-btn[data-view]').forEach(button => button.addEventListener('click', () => setView(button.dataset.view)));
  document.querySelector('.purge').addEventListener('click', () => {
    if (!confirm('Delete all completed tasks?')) return;
    request('purge').then(() => { cards().filter(card => taskData(card).completed).forEach(card => card.remove()); render(); }).catch(error => alert(error.message));
  });
  document.querySelector('.videoForm').addEventListener('submit', event => {
    event.preventDefault();
    const input = event.currentTarget.elements.youtubeId;
    request('addYoutube', { youtubeId: input.value.trim() }).then(result => {
      document.dispatchEvent(new CustomEvent('youtube-added', { detail: result.youtubeId }));
      input.value = '';
    }).catch(error => alert(error.message));
  });
  const settingsDialog = document.getElementById('settingsDialog');
  const settingsForm = document.getElementById('settingsForm');
  const durationSelect = document.getElementById('timerDuration');
  const themeSelect = document.getElementById('theme');
  let settings = { duration: '25', theme: 'light' };
  try {
    const saved = JSON.parse(localStorage.getItem('todoSettings') || 'null');
    if (saved && ['5', '15', '25', '45', '60'].includes(saved.duration) && ['light', 'dark'].includes(saved.theme)) {
      settings = saved;
    }
  } catch (error) {
    console.error('Unable to load settings:', error);
  }
  const applySettings = () => {
    document.body.classList.toggle('dark-theme', settings.theme === 'dark');
    document.dispatchEvent(new CustomEvent('timer-duration-change', { detail: Number(settings.duration) }));
  };
  applySettings();
  document.getElementById('settingsBtn').addEventListener('click', () => {
    durationSelect.value = settings.duration;
    themeSelect.value = settings.theme;
    settingsDialog.showModal();
  });
  document.getElementById('cancelSettings').addEventListener('click', () => settingsDialog.close());
  settingsForm.addEventListener('submit', event => {
    event.preventDefault();
    const next = { duration: durationSelect.value, theme: themeSelect.value };
    try {
      localStorage.setItem('todoSettings', JSON.stringify(next));
    } catch (error) {
      console.error('Unable to save settings:', error);
      alert('Settings could not be saved in this browser.');
      return;
    }
    settings = next;
    applySettings();
    settingsDialog.close();
  });
  search.addEventListener('input', render);
  titleInput.focus();

  const calendar = document.getElementById('calendarGrid');
  const today = new Date();
  document.getElementById('calendarMonthLabel').textContent = today.toLocaleDateString('en-US', { month: 'long', year: 'numeric' });
  ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'].forEach(day => {
    const label = document.createElement('div');
    label.className = 'cal-dow';
    label.textContent = day;
    calendar.appendChild(label);
  });
  for (let i = 0; i < 28; i++) {
    const day = new Date(today);
    day.setDate(today.getDate() - today.getDay() + i);
    const cell = document.createElement('button');
    cell.type = 'button';
    cell.className = `cal-cell${i === today.getDay() ? ' is-today' : ''}`;
    cell.textContent = day.getDate();
    calendar.appendChild(cell);
  }
  document.getElementById('clearDateFilterBtn').addEventListener('click', () => {
    setView('all');
  });
  render();
})();
