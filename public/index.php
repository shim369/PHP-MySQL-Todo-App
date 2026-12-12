<?php
namespace MyApp;

require_once(__DIR__ . '/../app/config.php');
require_once(__DIR__ . '/../app/UserLogic.php');
require_once(__DIR__ . '/../app/views/common.php');

use MyApp\Database;
use MyApp\Todo;
use MyApp\Utils;

$result = UserLogic::checkLogin();
$logout = filter_input(INPUT_POST, 'logout');
if (!$result || $logout) {
  header('Location: ' . \APP_BASE_PATH . '/login_form.php');
  return;
}

$login_user = $_SESSION['login_user'];
$pdo = Database::getInstance();
$userId = (int) $login_user['id'];
$todo = new Todo($pdo, $userId);
$todo->processPost();
$todos = $todo->getAll();
$videos = $todo->getVideoAll();
$videoList = json_decode($videos, true, 512, JSON_THROW_ON_ERROR);
$usingDefaultVideos = !$videoList;
if ($usingDefaultVideos) {
  $videoList = file(__DIR__ . '/../app/youtubeId.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if ($videoList === false) {
    throw new \RuntimeException('Unable to read the default YouTube video list.');
  }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="robots" content="noindex">
  <title><?php echo \TODO_APP_TITLE; ?></title>
  <?php include(__DIR__ . '/../app/views/head.php') ?>
  <script>
    let videos = <?php echo json_encode(array_values($videoList), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    let usingDefaultVideos = <?= $usingDefaultVideos ? 'true' : 'false' ?>;
    videos = videos.filter(video => /^[A-Za-z0-9_-]{11}$/.test(video));
    document.addEventListener('youtube-added', event => {
      if (usingDefaultVideos) videos = [];
      usingDefaultVideos = false;
      videos.push(event.detail);
    });
    function selectYoutube() {
      const box = document.getElementById('youtube_box');
      box.replaceChildren();
      if (!videos.length) {
        box.textContent = 'No videos available. Add a YouTube video ID to watch.';
        return;
      }
      const video = videos[Math.floor(Math.random() * videos.length)];
      const player = document.createElement('iframe');
      player.src = `https://www.youtube.com/embed/${encodeURIComponent(video)}`;
      player.title = 'YouTube video';
      player.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
      player.allowFullscreen = true;
      const link = document.createElement('a');
      link.href = `https://www.youtube.com/watch?v=${encodeURIComponent(video)}`;
      link.target = '_blank';
      link.rel = 'noopener noreferrer';
      link.textContent = 'Open on YouTube';
      box.append(player, link);
    }
  </script>
</head>
<body>
  <header class="topbar">
    <div class="brand"><span class="brand-dot"></span>Todo App</div>
    <div class="topbar-actions">
      <div class="search-box">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="11" cy="11" r="7"></circle><line x1="20" y1="20" x2="16.2" y2="16.2"></line>
        </svg>
        <input type="text" id="searchInput" class="search-input" placeholder="Search tasks..." aria-label="Search tasks">
      </div>
      <div class="session-actions">
        <div><div class="user-label">WORKSPACE PROFILE</div><div class="user-name"><?php echo Utils::h($login_user['name']); ?></div></div>
        <div class="avatar" title="Workspace Profile"><?php echo Utils::h(strtoupper(substr($login_user['name'], 0, 2))); ?></div>
        <form action="<?= \APP_BASE_PATH ?>/logout.php" method="POST"><input type="submit" name="logout" value="Logout"></form>
      </div>
    </div>
  </header>

  <div class="workspace" id="app" data-token="<?= Utils::h($_SESSION['token']); ?>">
    <nav class="sidebar" aria-label="Primary Views">
      <button type="button" class="nav-btn active" data-view="all" title="All Tasks" aria-label="All tasks" aria-pressed="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
      </button>
      <button type="button" class="nav-btn" data-view="active" title="In Progress" aria-label="In progress" aria-pressed="false">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
      </button>
      <button type="button" class="nav-btn" id="settingsBtn" title="Settings" aria-label="Settings" aria-haspopup="dialog">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 01-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-4 0v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 010-4h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 012.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 014 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 010 4h-.09a2 2 0 00-1.51 1z"/></svg>
      </button>
    </nav>

    <main class="main-stage">
      <div class="stage-header"><div><h1 class="stage-title" id="viewHeading">ALL TASKS</h1><p class="stage-subtitle" id="viewDateSub">Modernist task architecture</p></div></div>
      <form class="composer" id="mainForm" autocomplete="off">
        <input type="text" name="title" id="newTaskInput" class="composer-input" placeholder="Add a new task..." required>
        <input type="url" name="urls" id="newTaskUrl" class="date-picker" placeholder="Optional URL" aria-label="Task URL">
        <button type="submit" class="btn-add">+ Add</button>
      </form>
      <div class="filter-bar">
        <div class="filter-pills">
          <button type="button" class="pill active" data-shape-filter="all">All Tasks</button>
          <button type="button" class="pill" data-shape-filter="circle"><span class="mini-circle" style="width:8px;height:8px"></span> Urgent</button>
          <button type="button" class="pill" data-shape-filter="square"><span class="mini-square" style="width:8px;height:8px"></span> Studio</button>
          <button type="button" class="pill" data-shape-filter="line"><span class="mini-line" style="width:10px;height:2.5px"></span> Flow</button>
        </div>
        <button type="button" class="pill purge" title="Delete completed tasks">Purge completed</button>
        <span class="task-count" id="taskCounter">0 / 0 Completed</span>
      </div>
      <div class="task-list" id="taskList">
        <?php foreach ($todos as $todoItem) :
          $taskUrl = (string) ($todoItem->urls ?? '');
          $safeTaskUrl = in_array(strtolower((string) parse_url($taskUrl, PHP_URL_SCHEME)), ['http', 'https'], true) ? $taskUrl : '';
        ?>
          <div class="task-card<?= $todoItem->is_done ? ' completed' : ''; ?>"
               data-id="<?= Utils::h($todoItem->id); ?>"
               data-title="<?= Utils::h($todoItem->title); ?>"
               data-url="<?= Utils::h($safeTaskUrl); ?>"
               data-completed="<?= $todoItem->is_done ? '1' : '0'; ?>">
            <div class="task-left"><div class="bauhaus-marker" title="Change form"><div class="shape-circle"></div></div>
              <div class="task-content"><div class="task-title-row"><span class="task-title"><?= $safeTaskUrl ? '<a class="task-link" href="' . Utils::h($safeTaskUrl) . '" target="_blank" rel="noopener noreferrer">' . Utils::h($todoItem->title) . '</a>' : Utils::h($todoItem->title); ?></span></div>
                <div class="task-meta"><span class="yellow-accent-bar"></span><span class="task-tag">Task</span><span class="task-date-badge">Today</span></div>
              </div>
            </div>
            <div class="task-actions"><button type="button" class="icon-action edit" title="Edit task">✎</button><button type="button" class="icon-action delete" title="Delete task">×</button><button type="button" class="checkbox-box<?= $todoItem->is_done ? ' checked' : ''; ?>" aria-label="Toggle completed"><?= $todoItem->is_done ? '✓' : ''; ?></button></div>
          </div>
        <?php endforeach; ?>
      </div>
    </main>

    <aside class="right-panel">
      <section class="panel-section">
        <div class="panel-heading"><span>Project overview</span><span class="overview-caption" id="completionRateText">0% Done</span></div>
        <div class="mcm-art-wrapper">
          <svg class="mcm-svg" viewBox="0 0 220 220" aria-label="Project Overview">
            <circle id="mcmCircle1" class="mcm-shape" cx="84" cy="84" r="56" fill="#8A9A86" fill-opacity=".82"/>
            <rect id="mcmRect1" class="mcm-shape" x="102" y="34" width="88" height="88" rx="18" fill="#C87451" fill-opacity=".86"/>
            <circle id="mcmCircle2" class="mcm-shape" cx="84" cy="134" r="56" fill="#D58663" fill-opacity=".82"/>
            <rect id="mcmRect2" class="mcm-shape" x="102" y="96" width="88" height="94" rx="20" fill="#C9A23F" fill-opacity=".88"/>
          </svg>
          <div class="mcm-legend"><div class="legend-item"><span class="legend-val" id="statTotal" style="color:var(--bauhaus-red)">0</span><span class="legend-lbl">Total</span></div><div class="legend-item"><span class="legend-val" id="statActive" style="color:var(--bauhaus-blue)">0</span><span class="legend-lbl">Active</span></div><div class="legend-item"><span class="legend-val" id="statDone" style="color:var(--mcm-ochre)">0</span><span class="legend-lbl">Done</span></div></div>
        </div>
        <div class="tools-panel"><h2>Focus timer</h2><div id="timer">25:00</div><div class="timer-controls"><button id="start" type="button">Start</button><button id="stop" type="button">Stop</button><button id="reset" type="button">Reset</button></div></div>
      </section>
      <section class="panel-section">
        <div class="panel-heading"><span>Weekly calendar</span><button type="button" class="cal-nav-btn" id="clearDateFilterBtn">All</button></div>
        <div class="calendar-header-row"><span class="calendar-month" id="calendarMonthLabel"></span><span class="calendar-month" id="selectedDateBadge">Today</span></div>
        <div class="calendar-grid" id="calendarGrid"></div>
        <div class="tools-panel"><h2>Rest / YouTube</h2><form class="videoForm" autocomplete="off"><input type="text" name="youtubeId" placeholder="YouTube Video ID" aria-label="YouTube Video ID" required pattern="[A-Za-z0-9_-]{11}" title="Enter an 11-character YouTube video ID"><button type="submit">Add</button></form><button id="open" type="button">Open rest</button></div>
      </section>
    </aside>
  </div>
  <dialog id="settingsDialog" class="settings-dialog" aria-labelledby="settingsHeading">
    <form id="settingsForm">
      <h2 id="settingsHeading">Settings</h2>
      <label for="timerDuration">Focus timer</label>
      <select id="timerDuration" name="timerDuration">
        <option value="5">5 minutes</option>
        <option value="15">15 minutes</option>
        <option value="25">25 minutes</option>
        <option value="45">45 minutes</option>
        <option value="60">60 minutes</option>
      </select>
      <p>Changing the timer duration resets the current countdown.</p>
      <label for="theme">Theme</label>
      <select id="theme" name="theme">
        <option value="light">Light</option>
        <option value="dark">Dark</option>
      </select>
      <div class="settings-actions">
        <button type="button" id="cancelSettings">Cancel</button>
        <button type="submit">Save</button>
      </div>
    </form>
  </dialog>
  <div id="mask" class="hidden"><section id="modal" class="hidden"><div id="youtube_box"></div><button id="close" type="button">Close</button></section></div>
<?php include(__DIR__ . '/../app/views/common_footer.php') ?>
</body>
</html>
