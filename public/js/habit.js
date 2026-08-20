document.addEventListener("DOMContentLoaded", () => {
  const app = document.getElementById("habitApp");
  const habitModalElement = document.getElementById("habitModal");
  const confirmModalElement = document.getElementById("habitConfirmModal");

  if (!app || !habitModalElement || !confirmModalElement) {
    return;
  }

  const endpoint = app.dataset.endpoint || "habit.php";
  const csrfToken = app.dataset.csrfToken || "";
  const habitForm = document.getElementById("habitForm");
  const actionInput = document.getElementById("modal_action_type");
  const idInput = document.getElementById("modal_habit_id");
  const nameInput = document.getElementById("habit_name");
  const categoryInput = document.getElementById("category");
  const targetInput = document.getElementById("targetValue");
  const unitInput = document.getElementById("unit");
  const frequencyInput = document.getElementById("frequency");
  const timeInput = document.getElementById("habit_time");
  const daysSelector = document.getElementById("daysSelector");
  const modalTitle = document.getElementById("habitModalTitle");
  const modalSubmit = document.getElementById("habitModalSubmit");
  const confirmTitle = document.getElementById("habitConfirmTitle");
  const confirmQuestion = document.getElementById("habitConfirmQuestion");
  const confirmMessage = document.getElementById("habitConfirmMessage");
  const confirmButton = document.getElementById("habitConfirmButton");
  const confirmIcon = document.getElementById("habitConfirmIcon");
  const ajaxMessage = document.getElementById("habitAjaxMessage");
  let pendingAction = null;

  const updateDaysSelector = () => {
    const showDays = frequencyInput.value === "specific_days";
    daysSelector.hidden = !showDays;
    daysSelector.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
      if (!showDays) {
        checkbox.checked = false;
      }
    });
  };

  const showMessage = (message, type = "danger") => {
    if (!ajaxMessage) {
      window.alert(message);
      return;
    }
    ajaxMessage.className = `alert alert-${type}`;
    ajaxMessage.textContent = message;
    ajaxMessage.scrollIntoView({ behavior: "smooth", block: "center" });
  };

  const postAction = async (values) => {
    const formData = new FormData();
    Object.entries(values).forEach(([key, value]) => formData.append(key, value));
    formData.append("csrf_token", csrfToken);

    const response = await fetch(endpoint, {
      method: "POST",
      body: formData,
      headers: { "X-Requested-With": "XMLHttpRequest" },
    });
    const data = await response.json().catch(() => ({
      success: false,
      message: "The server returned an invalid response.",
    }));

    if (!response.ok || !data.success) {
      throw new Error(data.message || "The action could not be completed.");
    }

    return data;
  };

  frequencyInput.addEventListener("change", updateDaysSelector);

  habitModalElement.addEventListener("show.bs.modal", (event) => {
    const button = event.relatedTarget;
    habitForm.reset();
    idInput.value = "";
    actionInput.value = "create";
    modalTitle.textContent = "Add New Habit";
    modalSubmit.textContent = "Save Habit";

    if (button?.dataset.action === "edit") {
      actionInput.value = "update";
      idInput.value = button.dataset.habitId || "";
      nameInput.value = button.dataset.habitName || "";
      categoryInput.value = button.dataset.category || "";
      targetInput.value = button.dataset.targetValue || "";
      unitInput.value = button.dataset.unit || "";
      frequencyInput.value = button.dataset.frequency || "";
      timeInput.value = button.dataset.habitTime || "";
      modalTitle.textContent = "Edit Habit";
      modalSubmit.textContent = "Update Habit";

      const selectedDays = (button.dataset.selectedDays || "").split(",");
      daysSelector.querySelectorAll('input[type="checkbox"]').forEach((checkbox) => {
        checkbox.checked = selectedDays.includes(checkbox.value);
      });
    }

    updateDaysSelector();
  });

  document.addEventListener("click", (event) => {
    const statusButton = event.target.closest("[data-status][data-habit-id]");
    const deleteButton = event.target.closest(".btn-delete-habit");
    const button = statusButton || deleteButton;

    if (!button) {
      return;
    }

    const habitName = button.dataset.habitName || "this habit";

    if (deleteButton) {
      pendingAction = {
        action_type: "delete",
        habit_id: button.dataset.habitId,
      };
      confirmTitle.textContent = "Delete Habit";
      confirmQuestion.textContent = "Delete this habit?";
      confirmMessage.textContent = `${habitName} and its completion history will be permanently deleted.`;
      confirmButton.textContent = "Delete Habit";
      confirmIcon.innerHTML = '<i class="bi bi-trash" aria-hidden="true"></i>';
    } else {
      const status = button.dataset.status;
      pendingAction = {
        action_type: "update_status",
        habit_id: button.dataset.habitId,
        status,
      };
      const completed = status === "Completed";
      confirmTitle.textContent = completed ? "Complete Habit" : "Mark Habit as Failed";
      confirmQuestion.textContent = completed ? "Complete this habit?" : "Mark this habit as failed?";
      confirmMessage.textContent = `${habitName} will be recorded as ${status.toLowerCase()} for today.`;
      confirmButton.textContent = completed ? "Yes, Complete" : "Yes, Mark Failed";
      confirmIcon.innerHTML = completed
        ? '<i class="bi bi-check-lg" aria-hidden="true"></i>'
        : '<i class="bi bi-x-lg" aria-hidden="true"></i>';
    }

    bootstrap.Modal.getOrCreateInstance(confirmModalElement).show();
  });

  confirmButton.addEventListener("click", async () => {
    if (!pendingAction) {
      return;
    }

    confirmButton.disabled = true;
    try {
      await postAction(pendingAction);
      window.location.reload();
    } catch (error) {
      bootstrap.Modal.getInstance(confirmModalElement)?.hide();
      showMessage(error.message);
    } finally {
      confirmButton.disabled = false;
      pendingAction = null;
    }
  });
});
