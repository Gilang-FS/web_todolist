<div class="popup-container" id="popup-task">
    <div class="popup">
        <span class="close">&times;</span>
        <h2>Add New Task</h2>

        <form action="tambah_tugas.php" method="POST">
            <textarea name="task-input" placeholder="Write your task here.."></textarea>

            <label for="deadline">Deadline</label>
            <input type="date" name="deadline" id="deadline">

            <button type="submit" name="add-task">Add Task</button>
        </form>
    </div>
</div>
