document.addEventListener("DOMContentLoaded", function () {
    const taskForm = document.querySelector(".task-form form");
    const taskListContainer = document.querySelector(".tasks-list"); // Make sure you have this in your HTML

    if (!taskForm || !taskListContainer) return;

    taskForm.addEventListener("submit", function (e) {
        e.preventDefault(); // Prevent normal form submission

        const formData = new FormData(taskForm);

        // Optional: disable the button to prevent double submits
        const submitButton = taskForm.querySelector("button[type='submit']");
        submitButton.disabled = true;

        fetch("task_manager_ajax_handler.php", {
            method: "POST",
            body: formData
        })
            .then(response => response.json())
            .then(data => {
                submitButton.disabled = false;

                if (data.success) {
                    // Clear form fields
                    taskForm.reset();

                    // Add the new task to the task list dynamically
                    const newTaskHTML = `
                        <div class="task-item" data-task-id="${data.task.id}">
                            <h3>${data.task.title}</h3>
                            <p>${data.task.description || ""}</p>
                            <p>Due: ${data.task.due_date || "No due date"}</p>
                            <p>Status: ${data.task.status}</p>
                        </div>
                    `;
                    taskListContainer.insertAdjacentHTML("beforeend", newTaskHTML);
                } else {
                    alert(data.message || "Error creating task.");
                }
            })
            .catch(error => {
                console.error("AJAX Error:", error);
                alert("An error occurred while creating the task.");
                submitButton.disabled = false;
            });
    });
});
