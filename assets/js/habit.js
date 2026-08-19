// ========================================
// FREQUENCY / DAYS SELECTOR
// ========================================

function toggleDaysSelector() {
  const frequency = document.getElementById("frequency");
  const daysSelector = document.getElementById("daysSelector");

  if (!frequency || !daysSelector) {
    return;
  }

  if (frequency.value === "specific_days") {
    daysSelector.style.display = "block";
  } else {
    daysSelector.style.display = "none";

    // Uncheck all days
    const checkboxes = daysSelector.querySelectorAll('input[type="checkbox"]');

    checkboxes.forEach(function (checkbox) {
      checkbox.checked = false;
    });
  }
}

// ========================================
// HABIT MODAL - CREATE / EDIT
// ========================================

document.addEventListener("DOMContentLoaded", function () {
  const habitModal = document.getElementById("habitModal");

  if (!habitModal) {
    return;
  }

  const modalTitle = document.getElementById("modalTitle");

  const modalSubmitBtn = document.getElementById("modalSubmitBtn");

  const habitForm = document.getElementById("habitForm");

  const habitId = document.getElementById("modal_habit_id");

  const actionType = document.getElementById("modal_action_type");

  const habitName = document.getElementById("habit_name");

  const category = document.getElementById("category");

  const targetValue = document.getElementById("targetValue");

  const unit = document.getElementById("unit");

  const frequency = document.getElementById("frequency");

  const habitTime = document.getElementById("habit_time");

  // ========================================
  // MODAL OPEN
  // ========================================

  habitModal.addEventListener("show.bs.modal", function (event) {
    const button = event.relatedTarget;

    if (!button) {
      return;
    }

    const action = button.dataset.action;

    // ========================================
    // CREATE MODE
    // ========================================

    if (action === "create") {
      habitForm.reset();

      habitId.value = "";

      actionType.value = "create";

      modalTitle.textContent = "Add New Mission";

      modalSubmitBtn.textContent = "Save Habit";

      // Hide specific days
      toggleDaysSelector();
    }

    // ========================================
    // EDIT MODE
    // ========================================

    if (action === "edit") {
      actionType.value = "update";

      habitId.value = button.dataset.habitId || "";

      habitName.value = button.dataset.habitName || "";

      category.value = button.dataset.category || "";

      targetValue.value = button.dataset.targetValue || "";

      unit.value = button.dataset.unit || "";

      frequency.value = button.dataset.frequency || "";

      habitTime.value = button.dataset.habitTime || "";

      modalTitle.textContent = "Edit Habit";

      modalSubmitBtn.textContent = "Update Habit";

      toggleDaysSelector();

      // ------------------------------------
      // Restore selected days
      // ------------------------------------

      const selectedDays = button.dataset.selectedDays
        ? button.dataset.selectedDays.split(",")
        : [];

      document
        .querySelectorAll('input[name="days[]"]')
        .forEach(function (checkbox) {
          checkbox.checked = selectedDays.includes(checkbox.value);
        });
    }
  });

  // ========================================
  // RESET WHEN MODAL IS CLOSED
  // ========================================

  habitModal.addEventListener("hidden.bs.modal", function () {
    habitForm.reset();

    habitId.value = "";

    actionType.value = "create";

    modalTitle.textContent = "Add New Mission";

    modalSubmitBtn.textContent = "Save Habit";

    toggleDaysSelector();
  });
});

// ========================================
// DELETE HABIT
// ========================================

let selectedDeleteHabitId = null;

// ========================================
// OPEN DELETE CONFIRMATION MODAL
// ========================================

document.addEventListener("click", function (event) {
  const button = event.target.closest(".btn-delete-habit");

  if (!button) {
    return;
  }

  selectedDeleteHabitId = button.dataset.habitId;

  const habitName = button.dataset.habitName;

  document.getElementById("deleteHabitName").textContent = habitName;

  const modalElement = document.getElementById("deleteHabitModal");

  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

  modal.show();
});

// ========================================
// CONFIRM DELETE
// ========================================

document
  .getElementById("confirmDeleteHabit")
  .addEventListener("click", function () {
    if (!selectedDeleteHabitId) {
      alert("No habit selected.");

      return;
    }

    const formData = new FormData();

    formData.append("action_type", "delete");

    formData.append("habit_id", selectedDeleteHabitId);

    fetch("../index.php", {
      method: "POST",

      body: formData,
    })
      .then((response) => {
        return response.json();
      })

      .then((data) => {
        console.log("DELETE RESPONSE:", data);

        if (data.success) {
          // Close delete modal
          const modalElement = document.getElementById("deleteHabitModal");

          const modal = bootstrap.Modal.getInstance(modalElement);

          if (modal) {
            modal.hide();
          }

          selectedDeleteHabitId = null;

          window.location.reload();
        } else {
          alert(data.message || "Failed to delete habit.");
        }
      })

      .catch((error) => {
        console.error("DELETE ERROR:", error);

        alert("Something went wrong while deleting the habit.");
      });
  });

//Confirmation Message

let selectedHabitId = null;

document.addEventListener("click", function (event) {
  const button = event.target.closest(".btn-complete");

  if (!button) {
    return;
  }

  // Get ID from the selected row
  selectedHabitId = button.dataset.habitId;

  // Get habit name
  const habitName = button.dataset.habitName;

  // Display habit name in confirmation modal
  document.getElementById("completeHabitName").textContent = habitName;

  // Open confirmation modal
  const modalElement = document.getElementById("completeHabitModal");

  const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

  modal.show();
});

//Complete Habit
function completeHabit() {
  if (!selectedHabitId) {
    alert("No habit selected.");
    return;
  }

  const formData = new FormData();

  formData.append("action_type", "update_status");
  formData.append("habit_id", selectedHabitId);
  formData.append("status", "Completed");

  console.log("Sending request...");
  console.log("Habit ID:", selectedHabitId);

  fetch("../index.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => {
      console.log("HTTP status:", response.status);

      return response.text();
    })
    .then((result) => {
      console.log("RAW PHP RESPONSE:");
      console.log(result);

      let data;

      try {
        data = JSON.parse(result);
      } catch (error) {
        console.error("JSON ERROR:", error);
        console.error("PHP returned:", result);

        alert(
          "PHP did not return valid JSON.\n\n" + "Check the browser Console.",
        );

        return;
      }

      console.log("JSON DATA:", data);

      if (data.success) {
        console.log("SUCCESS!");
        console.log("Reloading page...");

        selectedHabitId = null;

        window.location.reload();
      } else {
        console.error("Backend failed:", data.message);

        alert(data.message || "Failed to complete habit.");
      }
    })
    .catch((error) => {
      console.error("FETCH ERROR:", error);

      alert("Something went wrong while completing the habit.");
    });

}

// ========================================
// CANCEL HABIT
// ========================================

let selectedCancelHabitId = null;


// ========================================
// OPEN CANCEL CONFIRMATION MODAL
// ========================================

document.addEventListener("click", function (event) {

    // Click on Cancel/X button
    const cancelButton =
        event.target.closest(".btn-cancel-habit");

    if (cancelButton) {

        selectedCancelHabitId =
            cancelButton.dataset.habitId || "";

        const habitName =
            cancelButton.dataset.habitName || "";

        const nameElement =
            document.getElementById("cancelHabitName");

        if (nameElement) {
            nameElement.textContent = habitName;
        }

        const modalElement =
            document.getElementById("cancelHabitModal");

        if (!modalElement) {
            console.error("cancelHabitModal not found.");
            return;
        }

        const modal =
            bootstrap.Modal.getOrCreateInstance(
                modalElement
            );

        modal.show();

        return;
    }


    // ========================================
    // CONFIRM CANCEL BUTTON
    // ========================================

    const confirmButton =
        event.target.closest("#confirmCancelBtn");

    if (!confirmButton) {
        return;
    }

    console.log(
        "Confirm cancel clicked."
    );

    console.log(
        "Selected habit ID:",
        selectedCancelHabitId
    );


    if (!selectedCancelHabitId) {

        alert("No habit selected.");

        return;
    }


    const formData = new FormData();

    formData.append(
        "action_type",
        "update_status"
    );

    formData.append(
        "habit_id",
        selectedCancelHabitId
    );

    formData.append(
        "status",
        "Failed"
    );


    console.log("Sending cancel request...");


    fetch("../index.php", {
        method: "POST",
        body: formData
    })

    .then(response => {

        console.log(
            "HTTP Status:",
            response.status
        );

        return response.text();

    })

    .then(result => {

        console.log(
            "RAW CANCEL RESPONSE:",
            result
        );


        let data;

        try {

            data = JSON.parse(result);

        } catch (error) {

            console.error(
                "Invalid JSON:",
                error
            );

            alert(
                "Backend returned an invalid response."
            );

            return;
        }


        console.log(
            "CANCEL DATA:",
            data
        );


        if (data.success) {

            console.log(
                "Cancel successful. Reloading..."
            );

            selectedCancelHabitId = null;

            window.location.reload();

        } else {

            console.error(
                "Cancel failed:",
                data.message
            );

            alert(
                data.message ||
                "Failed to cancel habit."
            );
        }

    })

    .catch(error => {

        console.error(
            "CANCEL FETCH ERROR:",
            error
        );

        alert(
            "Something went wrong while cancelling the habit."
        );

    });

});