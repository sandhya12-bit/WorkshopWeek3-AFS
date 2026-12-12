console.log("courses.js loaded");

const modal = document.getElementById("course-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");

/* ---------- Delete modal ---------- */

// Open the modal and load the delete confirmation from the server
async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = "Confirm Deletion?";
    modalBody.innerHTML = "<p>Loading...</p>";
    modal.classList.add("open");

    try {
        const response = await fetch(`/courses/${id}/delete`);
        if (!response.ok) throw new Error("Could not load content");

        const deleteForm = await response.text();
        modalBody.innerHTML = deleteForm;
    } catch {
        modalBody.innerHTML = "Failed to load content";
    }
}

// Close the modal (X button, Cancel button, or click outside)
document.addEventListener("click", (e) => {
    if (
        e.target.closest(".modal-close, [data-modal-close]") ||
        e.target === modal
    ) {
        modal.classList.remove("open");
    }
});

// Send the DELETE request with fetch
async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById("delete-confirmation");
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = "Deleting...";

    try {
        const response = await fetch(`/courses/${id}`, {
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": token,
                "X-Requested-With": "XMLHttpRequest",
                Accept: "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        // Remove the row from the table and close the modal
        document
            .querySelector(`tbody button[data-id="${id}"]`)
            ?.closest("tr")
            .remove();

        // Show the empty message if no rows are left
        const tbody = document.querySelector("table tbody");
        if (tbody.children.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7">No courses found.</td></tr>`;
        }

        modal.classList.remove("open");
    } catch (error) {
        console.error(error);
        alert("Could not delete the course. Please try again.");
    } finally {
        button.disabled = false;
        button.textContent = "Yes, Delete";
    }
}

/* ---------- Debounced search ---------- */

const searchInput = document.getElementById("search");
let controller = null;
let timeoutId;

// Wait 300ms after the user stops typing before sending the request
searchInput.addEventListener("input", () => {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(searchCourseRequest, 300);
});

async function searchCourseRequest() {
    // Cancel the previous request if it is still running
    if (controller) controller.abort();
    controller = new AbortController();

    const params = new URLSearchParams({ search: searchInput.value });

    const options = {
        headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
        },
        signal: controller.signal,
    };

    try {
        const response = await fetch(`/courses?${params}`, options);
        if (!response.ok) {
            throw new Error(`Server responded with: ${response.status}`);
        }

        const courses = await response.json();
        renderTable(courses);
    } catch (error) {
        // An aborted request is expected, not a real error
        if (error.name === "AbortError") return;
        console.log("Error occurred", error);
    }
}

// Render the JSON data into the table
function renderTable(courses) {
    const tbody = document.querySelector("table tbody");
    tbody.innerHTML = "";

    if (courses.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="7">No courses found.</td>
            </tr>
        `;
        return;
    }

    courses.forEach((course) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${course.id}</td>
            <td>${escapeHtml(course.name)}</td>
            <td>${course.duration} weeks</td>
            <td>${formatFee(course.fee)}</td>
            <td>${escapeHtml(course.difficulty)}</td>
            <td>${course.is_active ? "Yes" : "No"}</td>
            <td>
                <a href="/courses/${course.id}">View</a>
                <a href="/courses/${course.id}/edit">Edit</a>
                <button type="button" data-id="${course.id}" onclick="openDeleteModal(this)">
                    Delete
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// 1200 -> "1,200.00" (same as number_format in Blade)
function formatFee(fee) {
    return Number(fee).toLocaleString("en-US", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    });
}

// Prevent XSS, since course names are user-provided
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}