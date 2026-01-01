<div class="sidebar">
    <div class="profile">
        <?= htmlspecialchars($_SESSION['username']); ?>
    </div>

    <div class="menu">
        <a href="javascript:void(0)" class="add-task">+ Add task</a>
        <a href="home.php" class="<?= ($page == 'inbox') ? 'active' : '' ?>">Inbox</a>
        <a href="today.php" class="<?= ($page == 'today') ? 'active' : '' ?>">Today</a>
        <a href="upcoming.php" class="<?= ($page == 'upcoming') ? 'active' : '' ?>">Upcoming</a>
        <a href="completed.php" class="<?= ($page == 'completed') ? 'active' : '' ?>">Completed</a>
    </div>

    <div class="menu-title">MY PROJECTS</div>
    <div class="menu">
        <a href="myproject.php" class="<?= ($page == 'myproject') ? 'active' : '' ?>">
            Project List
        </a>
    </div>

    <div class="logout">
        <a href="logout.php">Logout</a>
    </div>
</div>
