document.addEventListener("DOMContentLoaded", function () {
  var tbody = document.querySelector(".admin-table tbody");
  var form = document.querySelector(".admin-form");
  var cancelBtn = document.getElementById("cancel-edit");
  if (!tbody || !form) return;

  var fieldEls = {
    title: document.getElementById("title"),
    lang: document.getElementById("lang"),
    status: document.getElementById("status"),
    started: document.getElementById("started"),
    repo: document.getElementById("repo"),
    desc: document.getElementById("desc")
  };

  // One error <span> per field, created once and reused.
  var errorEls = {};
  Object.keys(fieldEls).forEach(function (key) {
    var span = document.createElement("span");
    span.className = "field-error";
    span.id = key + "-error";
    fieldEls[key].insertAdjacentElement("afterend", span);
    errorEls[key] = span;
  });

  function setError(key, message) {
    errorEls[key].textContent = message;
    fieldEls[key].setAttribute("aria-invalid", "true");
  }

  function clearError(key) {
    errorEls[key].textContent = "";
    fieldEls[key].removeAttribute("aria-invalid");
  }

  function isValidHttpsUrl(value) {
    try {
      return new URL(value).protocol === "https:";
    } catch (err) {
      return false;
    }
  }

  function validateForm() {
    var isValid = true;

    if (fieldEls.title.value.trim() === "") {
      setError("title", "Title is required.");
      isValid = false;
    } else {
      clearError("title");
    }

    if (fieldEls.lang.value === "") {
      setError("lang", "Choose a language.");
      isValid = false;
    } else {
      clearError("lang");
    }

    if (fieldEls.status.value === "") {
      setError("status", "Choose a status.");
      isValid = false;
    } else {
      clearError("status");
    }

    if (fieldEls.started.value === "") {
      setError("started", "Start date is required.");
      isValid = false;
    } else if (new Date(fieldEls.started.value) > new Date()) {
      setError("started", "Start date can't be in the future.");
      isValid = false;
    } else {
      clearError("started");
    }

    if (!isValidHttpsUrl(fieldEls.repo.value.trim())) {
      setError("repo", "Enter a valid https:// link.");
      isValid = false;
    } else {
      clearError("repo");
    }

    if (fieldEls.desc.value.trim().length < 10) {
      setError("desc", "Description needs at least 10 characters.");
      isValid = false;
    } else {
      clearError("desc");
    }

    return isValid;
  }

  function showFeedback(message, kind) {
    var banner = document.getElementById("form-feedback");
    if (!banner) {
      banner = document.createElement("p");
      banner.id = "form-feedback";
      form.insertAdjacentElement("beforebegin", banner);
    }
    banner.textContent = message;
    banner.className = "form-feedback " + kind;
  }

  // Reads the full row's data back out
  function readRowData(row) {
    return {
      title: row.children[0].textContent,
      lang: row.children[1].textContent,
      status: row.children[2].textContent,
      started: row.dataset.started || "",
      repo: row.dataset.repo || "",
      desc: row.dataset.desc || ""
    };
  }

  function writeRowData(row, data) {
    row.children[0].textContent = data.title;
    row.children[1].textContent = data.lang;
    row.children[2].textContent = data.status;
    row.dataset.started = data.started;
    row.dataset.repo = data.repo;
    row.dataset.desc = data.desc;
  }

  function readFormData() {
    return {
      title: fieldEls.title.value.trim(),
      lang: fieldEls.lang.value,
      status: fieldEls.status.value,
      started: fieldEls.started.value,
      repo: fieldEls.repo.value.trim(),
      desc: fieldEls.desc.value.trim()
    };
  }

  function fillFormFrom(data) {
    fieldEls.title.value = data.title;
    fieldEls.lang.value = data.lang;
    fieldEls.status.value = data.status;
    fieldEls.started.value = data.started;
    fieldEls.repo.value = data.repo;
    fieldEls.desc.value = data.desc;
  }

  // Tracks which row the form is currently editing.
  // null = the next submit is a Create or a row = the next submit is an Update.
  var editingRow = null;

  function exitEditMode() {
    editingRow = null;
    form.reset();
    form.querySelector("button[type='submit']").textContent = "Save project";
    cancelBtn.hidden = true;
    Object.keys(fieldEls).forEach(clearError);
  }

// DELETE – its own function, given directly to each row's
// Delete button as that button's own listener.
  function deleteProject(event) {
    var row = event.target.closest("tr");
    if (row === editingRow) exitEditMode();
    row.remove();
  }

//     UPDATE: Loading a row into the form — own
//     function, given directly to each row's Edit link.
  function startEditingProject(event) {
    event.preventDefault();
    var row = event.target.closest("tr");
    editingRow = row;
    fillFormFrom(readRowData(row));
    form.querySelector("button[type='submit']").textContent = "Update project";
    cancelBtn.hidden = false;
    fieldEls.title.focus();
  }

  // Every row gets its Edit/Delete buttons wired here, individually, by name.
  function wireRowButtons(row) {
    row.querySelector(".edit-row").addEventListener("click", startEditingProject);
    row.querySelector(".delete-row").addEventListener("click", deleteProject);
  }

  // Wire up the rows that were already in the HTML.
  tbody.querySelectorAll("tr").forEach(wireRowButtons);

  // CREATE: Builds a new <tr> matching the existing rows' structure/classes exactly
  function createProject(data) {
    var row = document.createElement("tr");

    row.appendChild(document.createElement("td"));
    row.appendChild(document.createElement("td"));
    row.appendChild(document.createElement("td"));

    var actionsCell = document.createElement("td");
    actionsCell.className = "row-actions";

    var editLink = document.createElement("a");
    editLink.href = "#";
    editLink.className = "edit-row";
    editLink.textContent = "Edit";

    var deleteBtn = document.createElement("button");
    deleteBtn.type = "button";
    deleteBtn.className = "delete-row link-btn";
    deleteBtn.textContent = "Delete";

    actionsCell.append(editLink, deleteBtn);
    row.appendChild(actionsCell);

    writeRowData(row, data);
    tbody.appendChild(row);
    wireRowButtons(row);
  }

// UPDATE (saving the change) called from the submit handler when editingRow is set.
  function updateProject(row, data) {
    writeRowData(row, data);
  }

  form.addEventListener("submit", function (event) {
    event.preventDefault();

    if (!validateForm()) {
      showFeedback("Please fix the highlighted fields.", "error");
      return;
    }

    var data = readFormData();

    if (editingRow) {
      updateProject(editingRow, data);
      showFeedback("Project updated.", "success");
    } else {
      createProject(data);
      showFeedback("Project added below — this won't survive a page reload.", "success");
    }

    exitEditMode();
  });

  cancelBtn.addEventListener("click", exitEditMode);
});